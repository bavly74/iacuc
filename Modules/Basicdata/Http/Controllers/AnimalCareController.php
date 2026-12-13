<?php

namespace Modules\Basicdata\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Basicdata\Http\Requests\UpdateAnimalCareStatusRequest;
use Modules\Basicdata\Service\AnimalCareService;

class AnimalCareController extends Controller
{
    /**
     * @var AnimalCareService
     */
    private $animalCareService;

    public function __construct(AnimalCareService $animalCareService)
    {
        $this->animalCareService = $animalCareService;
    }

    public function index()
    {
        return view('basicdata::animalCare.index', [
            'data' => $this->animalCareService->getAllApplications(),
        ]);
    }

    public function show($id)
    {
        return view('basicdata::animalCare.show', [
            'application' => $this->animalCareService->getApplicationDetails((int) $id),
        ]);
    }

    public function updateStatus(UpdateAnimalCareStatusRequest $request, $id)
    {
        $data = $request->validated();

        $result = $this->animalCareService->updateApplicationStatus(
            (int) $id,
            $data['status'],
            $data['comments'] ?? null
        );

        $statusLabel = ucwords(str_replace('_', ' ', $data['status']));
        $redirect = redirect()->route('animal-care.show', ['id' => $id]);

        if ($result['mail_sent']) {
            return $redirect->with('success', "Application status updated to {$statusLabel} and notification email sent.");
        }

        return $redirect
            ->with('success', "Application status updated to {$statusLabel}.")
            ->with('error', 'Status was saved, but the notification email could not be sent. Please check mail settings.');
    }
}
