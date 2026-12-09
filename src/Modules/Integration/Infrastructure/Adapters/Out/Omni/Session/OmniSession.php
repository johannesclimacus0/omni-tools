<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Session;

use GuzzleHttp\Cookie\CookieJar;

final readonly class OmniSession
{
    public function __construct(
        public CookieJar $cookies,
        public string $csrf,
        public string $idLocalHash,
    ) {}
}
