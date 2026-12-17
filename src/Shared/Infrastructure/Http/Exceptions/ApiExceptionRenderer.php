<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Http\Exceptions;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniAuthenticationException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniConnectionRequiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniFileDownloadException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniRequestException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionBusyException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionRequiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionStorageException;

final class ApiExceptionRenderer
{
    private function __construct() {}

    public static function renderOmni(OmniException $exception, Request $request): ?JsonResponse
    {
        if (! self::isOmniRequest($request)) {
            return null;
        }

        return match (true) {
            $exception instanceof OmniAuthenticationException => self::error(
                'Omni authentication failed.',
                'OMNI_AUTHENTICATION_FAILED',
                422,
            ),

            $exception instanceof OmniSessionExpiredException => self::error(
                'Omni session expired.',
                'OMNI_SESSION_EXPIRED',
                401,
            ),

            $exception instanceof OmniInvalidResponseException => self::error(
                'Invalid response from Omni.',
                'OMNI_INVALID_RESPONSE',
                502,
            ),

            $exception instanceof OmniRequestException && $exception->status === null => self::error(
                'Omni service is unavailable.',
                'OMNI_UNAVAILABLE',
                503,
            ),

            $exception instanceof OmniSessionBusyException => self::error(
                'Omni session is busy. Please try again.',
                'OMNI_SESSION_BUSY',
                503,
            )->header('Retry-After', '1'),

            $exception instanceof OmniRequestException => self::error(
                'Omni request failed.',
                'OMNI_REQUEST_FAILED',
                self::resolveRequestStatus($exception),
            ),

            $exception instanceof OmniSessionStorageException => self::error(
                'Failed to access Omni session.',
                'OMNI_SESSION_STORAGE_FAILED',
                500,
            ),

            $exception instanceof OmniConnectionRequiredException => self::error(
                'Omni connection required.',
                'OMNI_CONNECTION_REQUIRED',
                401,
            ),

            $exception instanceof OmniSessionRequiredException => self::error(
                'HTTP session is required.',
                'OMNI_SESSION_REQUIRED',
                400,
            ),

            $exception instanceof OmniFileDownloadException => self::error(
                'Failed to download file from Omni.',
                'OMNI_FILE_DOWNLOAD_FAILED',
                502,
            ),

            default => self::error(
                'An unexpected Omni error occurred.',
                'OMNI_ERROR',
                500,
            ),
        };
    }

    public static function renderConnection(ConnectionException $exception, Request $request): ?JsonResponse
    {
        if (! self::isOmniRequest($request)) {
            return null;
        }

        return self::error(
            'Omni service is unavailable.',
            'OMNI_UNAVAILABLE',
            503,
        );
    }

    public static function renderInvalidQuery(InvalidQueryException $exception, Request $request): ?JsonResponse
    {
        if (! self::isOmniRequest($request)) {
            return null;
        }

        return self::error(
            $exception->getMessage(),
            'INVALID_QUERY',
            422,
        );
    }

    public static function error(string $message, string $code, int $status): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'code' => $code,
        ], $status)->header(
            'Cache-Control',
            'private, no-store',
        );
    }

    public static function isOmniRequest(Request $request): bool
    {
        $prefix = trim(Config::string('app.api_prefix'), '/').'/omni';

        return $request->is($prefix, $prefix.'/*');
    }

    private static function resolveRequestStatus(OmniRequestException $exception): int
    {
        return match ($exception->status) {
            null, 429, 503, 504 => 503,
            default => 502,
        };
    }
}
