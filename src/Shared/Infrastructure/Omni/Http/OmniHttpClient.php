<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Http;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

final class OmniHttpClient
{
    public function create(CookieJar $cookies): PendingRequest
    {
        return Http::baseUrl(Config::string('omni.base_url'))
            ->connectTimeout(Config::integer('omni.http.connect_timeout'))
            ->timeout(Config::integer('omni.http.timeout'))
            ->withoutRedirecting()
            ->withOptions(['cookies' => $cookies]);
    }
}
