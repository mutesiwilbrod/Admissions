<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class AdmissionDecisionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application) {}

    public function envelope(): Envelope
    {
        $subject = $this->application->status === 'ADMITTED'
            ? 'Congratulations! You have been Admitted - MIU'
            : 'Application Decision - MIU Admissions';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admission-decision');
    }

    public function attachments(): array
    {
        if ($this->application->status === 'ADMITTED' && $this->application->admission_letter_path) {
            $path = Storage::path($this->application->admission_letter_path);
            if (file_exists($path)) {
                return [
                    Attachment::fromPath($path)->as('AdmissionLetter.pdf')->withMime('application/pdf'),
                ];
            }
        }
        return [];
    }
}
