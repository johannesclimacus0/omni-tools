<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication;

use DOMDocument;
use DOMXPath;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;

final class CsrfExtractor
{
    public function extract(string $html): string
    {
        $document = new DOMDocument;

        $previous = libxml_use_internal_errors(true);

        try {
            if ($html === '' || ! $document->loadHTML($html, LIBXML_NONET)) {
                throw new OmniInvalidResponseException('Invalid HTML.');
            }

            $token = new DOMXPath($document)->evaluate(
                'string(//meta[@name="csrf-token"]/@content)',
            );

            if (! is_string($token) || $token === '') {
                throw new OmniInvalidResponseException('CSRF token not found.');
            }

            return $token;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }
}
