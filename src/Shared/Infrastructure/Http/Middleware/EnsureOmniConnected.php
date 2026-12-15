<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;
use Symfony\Component\HttpFoundation\Response;

final class EnsureOmniConnected
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next): Response
    {
        OmniSessionResolver::requireId($request);

        return $next($request);
    }
}
