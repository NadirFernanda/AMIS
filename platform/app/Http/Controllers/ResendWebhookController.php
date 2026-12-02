<?php

namespace App\Http\Controllers;

use App\Support\ResendInboundMessageImporter;
use App\Support\ResendWebhookVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ResendWebhookController extends Controller
{
    public function __invoke(Request $request, ResendWebhookVerifier $verifier, ResendInboundMessageImporter $importer)
    {
        if (! $verifier->verify($request)) {
            return response('Assinatura inválida.', 401);
        }

        try {
            $event = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return response('JSON inválido.', 400);
        }

        if (! is_array($event)) {
            return response('Evento inválido.', 400);
        }

        if (! in_array($event['type'] ?? null, ['email.received', 'inbox.email.received'], true)) {
            return response()->noContent();
        }

        try {
            $importer->import($event);
        } catch (Throwable $exception) {
            Log::error('Não foi possível importar um e-mail recebido do Resend.', [
                'email_id' => $event['data']['email_id'] ?? null,
                'exception' => $exception,
            ]);

            return response('Falha ao importar e-mail.', 500);
        }

        return response()->noContent();
    }
}
