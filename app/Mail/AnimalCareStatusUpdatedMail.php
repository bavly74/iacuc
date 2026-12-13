<?php

namespace App\Mail;

use App\AnimalCareApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AnimalCareStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var AnimalCareApplication
     */
    public $application;

    /**
     * @var string
     */
    public $statusLabel;

    public function __construct(AnimalCareApplication $application)
    {
        $this->application = $application;
        $this->statusLabel = ucwords(str_replace('_', ' ', $application->status ?? 'pending'));
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject("IACUC Application #{$this->application->id} Status Update: {$this->statusLabel}")
            ->view('emails.animal-care-status-updated');
    }
}
