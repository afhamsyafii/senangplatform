<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

final class ContactCaptcha
{
    public function passes(string $token, string $host): bool
    {
        $secret = config('services.recaptcha.secret_key');
        $site = config('services.recaptcha.site_key');
        if (! is_string($secret) || blank($secret) || ! is_string($site) || blank($site)) {
            return false;
        }
        try {
            $response = Http::asForm()->withoutRedirecting()->connectTimeout(3)->timeout(6)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                ]);
            $result = $response->json();

            return $response->ok() && is_array($result) && ($result['success'] ?? null) === true
                && ($result['hostname'] ?? null) === $host;
        } catch (ConnectionException|\JsonException) {
            return false;
        }
    }
}
