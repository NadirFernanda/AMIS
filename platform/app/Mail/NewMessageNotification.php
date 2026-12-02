<?php

namespace App\Mail;

use App\Models\Mensagem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Mensagem $mensagem) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Novo pedido no site AMIS: ' . $this->mensagem->subject,
            replyTo: [$this->mensagem->email],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-message');
    }
}
