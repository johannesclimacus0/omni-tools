<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

use GuzzleHttp\Cookie\CookieJar;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

final readonly class OmniSession
{
    public function __construct(
        public CookieJar $cookies,
        public string $csrf,
        public string $idLocalHash,
        public ?OmniAccountIdentityDTO $account = null,
    ) {}
}
