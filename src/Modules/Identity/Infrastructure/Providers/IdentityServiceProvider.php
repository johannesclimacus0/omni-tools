<?php

declare(strict_types=1);

namespace OmniTools\Modules\Identity\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

final class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(FortifyServiceProvider::class);
    }
}
