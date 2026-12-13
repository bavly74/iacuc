<?php

namespace Modules\Basicdata\Service;

use App\AnimalCareApplication;
use App\Mail\AnimalCareStatusUpdatedMail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AnimalCareService
{
    /**
     * Get all Animal Care applications with summary relations for the admin table.
     *
     * @return Collection
     */
    public function getAllApplications(): Collection
    {
        return AnimalCareApplication::with(['faculty', 'department', 'researchDetail'])
            ->latest()
            ->get();
    }

    /**
     * Get a single Animal Care application with all related sections.
     *
     * @param int $id
     * @return AnimalCareApplication
     */
    public function getApplicationDetails(int $id): AnimalCareApplication
    {
        return AnimalCareApplication::with([
            'faculty',
            'department',
            'supervisors',
            'researchDetail',
            'animalInfo',
            'methodology',
            'researchRisk.chemicals',
        ])->findOrFail($id);
    }

    /**
     * Update the review status and optional comment for an application, then notify the applicant by email.
     *
     * @param int $id
     * @param string $status
     * @param string|null $comments
     * @return array{application: AnimalCareApplication, mail_sent: bool}
     */
    public function updateApplicationStatus(int $id, string $status, ?string $comments = null): array
    {
        $application = AnimalCareApplication::with('researchDetail')->findOrFail($id);
        $requiresComment = in_array($status, ['minor_changes', 'deferred'], true);

        $application->update([
            'status' => $status,
            'comments' => $requiresComment ? $comments : null,
        ]);

        $mailSent = $this->sendStatusNotification($application);

        return [
            'application' => $application,
            'mail_sent' => $mailSent,
        ];
    }

    /**
     * Send status update email to the applicant.
     *
     * @param AnimalCareApplication $application
     * @return bool
     */
    private function sendStatusNotification(AnimalCareApplication $application): bool
    {
        if (empty($application->email)) {
            return false;
        }

        try {
            Mail::to($application->email)->send(new AnimalCareStatusUpdatedMail($application));
            return true;
        } catch (Throwable $e) {
            Log::error('Failed to send Animal Care status update email', [
                'application_id' => $application->id,
                'email' => $application->email,
                'status' => $application->status,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
