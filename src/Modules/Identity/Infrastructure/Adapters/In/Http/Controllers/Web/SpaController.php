<?php

namespace OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Web;

use Illuminate\Contracts\View\View;

class SpaController
{
    /**
     * Serve the Blade SPA shell for browser routes.
     */
    public function __invoke(): View
    {
        return view('app');
    }
}
