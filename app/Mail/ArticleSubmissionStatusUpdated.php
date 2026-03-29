<?php

namespace App\Mail;

use App\Models\ArticleSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ArticleSubmissionStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;

    public function __construct(ArticleSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan Status Kiriman Tulisan Anda',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.submissions.status_updated',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
