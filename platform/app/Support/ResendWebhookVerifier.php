<?php

namespace App\Support;

use Illuminate\Http\Request;

class ResendWebhookVerifier
{
    public function verify(Request $request): bool
    {
        $secret = (string) config('services.resend.webhook_secret');
        $id = (string) $request->header('svix-id');
        $timestamp = (string) $request->header('svix-timestamp');
        $signatures = (string) $request->header('svix-signature');

        if (! str_starts_with($secret, 'whsec_') || $id === '' || ! ctype_digit($timestamp) || $signatures === '') {
            return false;
        }

        if (abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $key = base64_decode(substr($secret, 6), true);
        if ($key === false) {
            return false;
        }

        $expected = base64_encode(hash_hmac('sha256', $id.'.'.$timestamp.'.'.$request->getContent(), $key, true));
        foreach (preg_split('/\s+/', trim($signatures)) as $signature) {
            if (str_starts_with($signature, 'v1,') && hash_equals($expected, substr($signature, 3))) {
                return true;
            }
        }

        return false;
    }
}
