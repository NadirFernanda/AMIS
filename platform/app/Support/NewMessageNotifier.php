<?php

namespace App\Support;

use App\Mail\NewMessageNotification;
use App\Models\Mensagem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NewMessageNotifier
{
    public function send(Mensagem $mensagem): void
    {
        $address = config('mail.notification_address');

        if (! $address) {
            return;
        }

        try {
            Mail::to($address)->send(new NewMessageNotification($mensagem));
        } catch (Throwable $exception) {
            Log::error('Não foi possível enviar a notificação do pedido.', [
                'mensagem_id' => $mensagem->id,
                'exception' => $exception,
            ]);
        }
    }
}
