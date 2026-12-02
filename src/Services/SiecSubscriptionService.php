<?php

namespace iEducar\Packages\PreMatricula\Services;

use Illuminate\Support\Facades\Http;

class SiecSubscriptionService
{
    public function find(string $protocol): ?array
    {
        $protocol = trim($protocol);

        if ($protocol === '') {
            return null;
        }

        $baseUrl = config('prematricula.siec.url');
        $token = config('prematricula.siec.token');

        if (empty($baseUrl) || empty($token)) {
            return null;
        }

        $url = rtrim($baseUrl, '/') . '/inscricao/' . rawurlencode($protocol);

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->get($url);

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }
}