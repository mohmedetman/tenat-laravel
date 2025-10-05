<?php

namespace Modules\School\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class ApprovedSchool extends Mailable
{
    use Queueable, SerializesModels;

    private array $data;

    public function __construct(
        array $data,
        string $subject = 'Approval Email',
    ) {
        $this->subject = $subject;
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope;
    }

    public function content(): Content
    {
        return new Content(
            $this->view,
            with: [
                'system_number' => $this->data['system_number'],
            ]
        );
    }

    /**
     * Build the message.
     */
    public function build(): ApprovedSchool
    {
        return $this->view('school::approval-email', ['data' => $this->data]);
    }
}
