<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication;

use DOMDocument;
use DOMXPath;
use RuntimeException;

final class CsrfExtractor
{
    public function extract(string $html): string
    {
        $document = new DOMDocument;

        $previous = libxml_use_internal_errors(true);

        try {
            if ($html === '' || ! $document->loadHTML($html, LIBXML_NONET)) {
                throw new RuntimeException('Invalid HTML.');
            }

            $token = new DOMXPath($document)->evaluate(
                'string(//meta[@name="csrf-token"]/@content)',
            );

            if (! is_string($token) || $token === '') {
                throw new RuntimeException('CSRF token not found.');
            }

            return $token;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }
}
