<?php

namespace Core\Email\Mail;

use App\Services\Interfaces\FileManagerServiceInterface;
use finfo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BaseMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $mailSubject;
    protected $mailContent;
    protected $mailAttachment;

    public function __construct($subject, $content, $attachment = [])
    {
        $this->mailSubject = $subject;
        $this->mailContent = $content;
        $this->mailAttachment = $attachment;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->mailSubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            htmlString: $this->mailContent
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $fileManager = app()->make(FileManagerServiceInterface::class);
        $result = [];

        if ($this->mailAttachment) {
            $mailAttachment = is_array($this->mailAttachment) ? $this->mailAttachment : [$this->mailAttachment];

            foreach ($mailAttachment as $attachmentPath) {
                $attachmentFile = $fileManager->getUri($attachmentPath);
                $content = file_get_contents($attachmentFile['uri']);
                $fileInfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $fileInfo->buffer($content);
                $result[] = Attachment::fromData(fn () => $content, basename($attachmentPath));
            }
        }

        return $result;
    }
}
