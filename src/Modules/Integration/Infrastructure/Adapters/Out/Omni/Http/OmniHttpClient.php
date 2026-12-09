<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Http;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

final class OmniHttpClient
{
    public function create(CookieJar $cookies): PendingRequest
    {
        return Http::baseUrl('https://omni.top-academy.ru')
            ->connectTimeout(10)
            ->timeout(30)
            ->withoutRedirecting()
            ->withOptions(['cookies' => $cookies]);
    }
}
