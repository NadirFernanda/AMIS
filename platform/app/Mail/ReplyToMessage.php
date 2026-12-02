<?php

namespace App\Mail;

use App\Models\Mensagem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class ReplyToMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Mensagem $mensagem,
        public string $resposta,
        public string $fromAddress,
        public string $internetMessageId,
        public ?string $replyToMessageId = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->fromAddress, (string) config('mail.from.name', 'AMIS')),
            subject: 'Re: '.$this->mensagem->subject_label.' [AMIS #'.$this->mensagem->id.']',
        );
    }

    public function headers(): Headers
    {
        $references = $this->replyToMessageId ? [trim($this->replyToMessageId, '<>')] : [];

        return new Headers(
            messageId: trim($this->internetMessageId, '<>'),
            references: $references,
            text: $this->replyToMessageId ? ['In-Reply-To' => $this->replyToMessageId] : [],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.reply-message');
    }
}
