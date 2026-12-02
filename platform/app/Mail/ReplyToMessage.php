<?php

namespace App\Mail;

use App\Models\Mensagem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReplyToMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Mensagem $mensagem,
        public string $resposta,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Re: ' . $this->mensagem->subject_label . ' — AMIS');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.reply-message');
    }
}
