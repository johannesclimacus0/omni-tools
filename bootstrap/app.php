<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Homework\Application\Exceptions\HomeworkExportException;
use OmniTools\Modules\Homework\Infrastructure\Exceptions\ArchiveException;
use OmniTools\Modules\Homework\Infrastructure\Exceptions\TemporaryFileException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountConflictException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountProfileMismatchException;
use OmniTools\Modules\Workload\Application\Exceptions\MissingPaymentRateException;
use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateConflictException;
use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateNotFoundException;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationNotFoundException;
use OmniTools\Modules\Workload\Application\Exceptions\SalaryCalculationOverflowException;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;
use OmniTools\Shared\Infrastructure\Http\Exceptions\ApiExceptionRenderer;
use OmniTools\Shared\Infrastructure\Http\Middleware\EnsureOmniConnected;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniAuthenticationException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniConnectionRequiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionRequiredException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: static function (): void {
            Route::middleware('api')
                ->prefix(config('app.api_prefix', 'api/v1'))
                ->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(static function (Middleware $middleware): void {
        $middleware->statefulApi();

        $middleware->alias(['omni.connected' => EnsureOmniConnected::class]);
    })
    ->withExceptions(static function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            static function (Request $request): bool {
                $apiPrefix = trim(
                    (string) config('app.api_prefix', 'api/v1'), '/',
                );

                return $request->is($apiPrefix, $apiPrefix.'/*') || $request->expectsJson();
            },
        );

        $exceptions->render(ApiExceptionRenderer::renderOmni(...));

        $exceptions->render(ApiExceptionRenderer::renderInvalidQuery(...));

        $exceptions->render(
            static function (OmniAccountConflictException $exception, Request $request): ?JsonResponse {
                if (! ApiExceptionRenderer::isOmniRequest($request)) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    $exception->getMessage(),
                    'OMNI_ACCOUNT_CONFLICT',
                    409,
                );
            },
        );

        $exceptions->render(
            static function (OmniAccountNotFoundException $exception, Request $request): ?JsonResponse {
                if (! $request->routeIs('omni.accounts.*', 'omni.connect')) {
                    return null;
                }

                return ApiExceptionRenderer::error('Omni account not found.', 'OMNI_ACCOUNT_NOT_FOUND', 404);
            },
        );

        $exceptions->render(
            static function (OmniAccountProfileMismatchException $exception, Request $request): ?JsonResponse {
                if (! $request->routeIs('omni.accounts.*')) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    $exception->getMessage(),
                    'OMNI_ACCOUNT_PROFILE_MISMATCH',
                    409,
                );
            },
        );

        $exceptions->respond(static function (Response $response, Throwable $exception, Request $request): Response {
            if ($request->routeIs('omni.accounts.*')) {
                $response->headers->set('Cache-Control', 'private, no-store');
            }

            return $response;
        });

        $exceptions->render(
            static function (HomeworkExportException $exception, Request $request): ?JsonResponse {
                if (! ApiExceptionRenderer::isOmniRequest($request)) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    $exception->getMessage(),
                    'HOMEWORK_EXPORT_FAILED',
                    422,
                );
            },
        );

        $exceptions->render(
            static function (ArchiveException $exception, Request $request): ?JsonResponse {
                if (! ApiExceptionRenderer::isOmniRequest($request)) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    'Failed to create archive.',
                    'ARCHIVE_FAILED',
                    500,
                );
            },
        );

        $exceptions->render(
            static function (TemporaryFileException $exception, Request $request): ?JsonResponse {
                if (! ApiExceptionRenderer::isOmniRequest($request)) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    'Failed to process temporary file.',
                    'TEMPORARY_FILE_FAILED',
                    500,
                );
            },
        );

        $exceptions->render(
            static function (SalaryCalculationOverflowException $exception, Request $request): ?JsonResponse {
                if (! ApiExceptionRenderer::isOmniRequest($request)) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    'Salary calculation exceeds the supported range.',
                    'SALARY_CALCULATION_OVERFLOW',
                    422,
                );
            },
        );

        $exceptions->render(
            static function (PaymentRateNotFoundException $exception, Request $request): ?JsonResponse {
                if (! $request->routeIs('payment-rates.*')) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    'Payment rate not found.',
                    'PAYMENT_RATE_NOT_FOUND',
                    404,
                );
            },
        );

        $exceptions->render(
            static function (SalaryCalculationNotFoundException $exception, Request $request): ?JsonResponse {
                if (! $request->routeIs('salary-calculations.*')) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    'Salary calculation not found.',
                    'SALARY_CALCULATION_NOT_FOUND',
                    404,
                );
            },
        );

        $exceptions->render(
            static function (PaymentRateConflictException $exception, Request $request): ?JsonResponse {
                if (! $request->routeIs('payment-rates.*')) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    'A payment rate already exists for this effective date.',
                    'PAYMENT_RATE_CONFLICT',
                    409,
                );
            },
        );

        $exceptions->render(
            static function (MissingPaymentRateException $exception, Request $request): ?JsonResponse {
                if (! $request->routeIs('workload.salary.historical', 'workload.salary.historical.save')) {
                    return null;
                }

                return ApiExceptionRenderer::error(
                    $exception->getMessage(),
                    'MISSING_PAYMENT_RATE',
                    422,
                );
            },
        );

        $exceptions->dontReport([
            InvalidQueryException::class,
            HomeworkExportException::class,
            OmniAuthenticationException::class,
            OmniAccountConflictException::class,
            OmniAccountNotFoundException::class,
            OmniAccountProfileMismatchException::class,
            OmniSessionExpiredException::class,
            OmniConnectionRequiredException::class,
            OmniSessionRequiredException::class,
            PaymentRateNotFoundException::class,
            SalaryCalculationNotFoundException::class,
            PaymentRateConflictException::class,
            MissingPaymentRateException::class,
        ]);
    })->create();
