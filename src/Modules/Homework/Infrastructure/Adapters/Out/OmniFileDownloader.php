<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out;

use finfo;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use OmniTools\Modules\Homework\Application\DTO\DownloadedFileDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\FileDownloader;
use Psr\Http\Message\StreamInterface;
use RuntimeException;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Throwable;

final class OmniFileDownloader implements FileDownloader
{
    private const int MAX_FILE_SIZE = 50 * 1024 * 1024;

    private const int CHUNK_SIZE = 8192;

    private const int DOWNLOAD_TIMEOUT = 60;

    public function download(string $url): DownloadedFileDTO
    {
        $this->validateUrl($url, 'fs.top-academy.ru');

        $path = parse_url($url, PHP_URL_PATH);

        if (! is_string($path)) {
            throw new RuntimeException('Invalid Omni file path.');
        }

        $redirectUrl = $this->resolveDownloadUrl($url);

        $tempFilePath = tempnam(sys_get_temp_dir(), 'omni-homework-');

        if ($tempFilePath === false) {
            throw new RuntimeException('Failed to create temporary file.');
        }

        try {
            $response = Http::withoutRedirecting()
                ->connectTimeout(20)
                ->timeout(self::DOWNLOAD_TIMEOUT)
                ->withHeaders([
                    'Accept-Encoding' => 'identity',
                ])
                ->withOptions([
                    'stream' => true,
                    'read_timeout' => 30,
                    'decode_content' => false,
                ])
                ->retry(
                    times: 3,
                    sleepMilliseconds: 1000,
                    when: static fn (Throwable $exception): bool => $exception instanceof ConnectionException,
                    throw: false,
                )
                ->get($redirectUrl);

            $stream = $response->toPsrResponse()->getBody();

            try {
                if ($response->status() !== 200) {
                    throw new RuntimeException('Failed to download file.');
                }

                $expectedSize = $this->parseContentLength(
                    $response->header('Content-Length'),
                );

                $size = $this->saveStream($stream, $tempFilePath);

                if ($expectedSize !== null && $size !== $expectedSize) {
                    throw new RuntimeException('Incomplete file download.');
                }

                $filename = $this->extractFilename(
                    $response->header('Content-Disposition'),
                    $redirectUrl,
                );

                $mimeType = new finfo(FILEINFO_MIME_TYPE)->file($tempFilePath);

                return new DownloadedFileDTO(
                    path: $tempFilePath,
                    filename: $filename,
                    mimeType: $mimeType ?: 'application/octet-stream',
                    size: $size,
                );
            } finally {
                $stream->close();
            }
        } catch (Throwable $exception) {
            @unlink($tempFilePath);

            throw $exception;
        }
    }

    private function resolveDownloadUrl(string $url): string
    {
        $response = Http::withoutRedirecting()
            ->connectTimeout(10)
            ->timeout(15)
            ->withOptions([
                'stream' => true,
                'read_timeout' => 10,
            ])
            ->get($url);

        try {
            if ($response->status() !== 302) {
                throw new RuntimeException('Expected download redirect.');
            }

            $redirectUrl = $response->header('Location');

            $this->validateUrl($redirectUrl, 's3.twcstorage.ru');

            return $redirectUrl;
        } finally {
            $response->toPsrResponse()->getBody()->close();
        }
    }

    private function validateUrl(string $url, string $allowedHost): void
    {
        $parts = parse_url($url);

        if (
            $parts === false
            || ($parts['scheme'] ?? null) !== 'https'
            || ($parts['host'] ?? null) !== $allowedHost
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['fragment'])
            || ($parts['port'] ?? 443) !== 443
            || str_contains($url, '\\')
            || preg_match('/[\x00-\x20\x7F]/', $url) === 1
        ) {
            throw new RuntimeException('Invalid download URL.');
        }
    }

    private function parseContentLength(string $header): ?int
    {
        if ($header === '') {
            return null;
        }

        $size = filter_var(
            $header,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                    'max_range' => self::MAX_FILE_SIZE,
                ],
            ],
        );

        if (! is_int($size)) {
            throw new RuntimeException('File size must be an integer between 0 and '.self::MAX_FILE_SIZE.' bytes.');
        }

        return $size;
    }

    private function saveStream(StreamInterface $stream, string $path): int
    {
        $file = fopen($path, 'wb');

        if ($file === false) {
            throw new RuntimeException('Failed to open temporary file.');
        }

        $size = 0;
        $deadline = microtime(true) + self::DOWNLOAD_TIMEOUT;

        try {
            while (true) {
                if (microtime(true) >= $deadline) {
                    throw new RuntimeException('Download timed out.');
                }

                $chunk = $stream->read(self::CHUNK_SIZE);

                if (microtime(true) >= $deadline) {
                    throw new RuntimeException('Download timed out.');
                }

                if ($chunk === '') {
                    if ($stream->eof()) {
                        break;
                    }

                    throw new RuntimeException('Failed to read stream.');
                }

                $length = strlen($chunk);
                $size += $length;

                if ($size > self::MAX_FILE_SIZE) {
                    throw new RuntimeException('File size limit exceeded.');
                }

                if (fwrite($file, $chunk) !== $length) {
                    throw new RuntimeException('Failed to write file.');
                }
            }

            return $size;
        } finally {
            fclose($file);
        }
    }

    private function extractFilename(string $disposition, string $url): string
    {
        $parameters = HeaderUtils::combine(HeaderUtils::split($disposition, ';='));

        $filename = $parameters['filename*'] ?? null;

        if (
            is_string($filename)
            && preg_match("/^UTF-8'[^']*'(.*)$/i", $filename, $matches) === 1
        ) {
            $filename = rawurldecode($matches[1]);
        } else {
            $filename = $parameters['filename'] ?? null;
        }

        if (! is_string($filename) || $filename === '') {
            $path = parse_url($url, PHP_URL_PATH);

            $filename = is_string($path) ? rawurldecode(basename($path)) : 'downloaded_file';
        }

        $filename = basename(str_replace('\\', '/', $filename));

        $filename = preg_replace(
            '/[\x00-\x1F\x7F<>:"|?*]/',
            '_',
            $filename,
        ) ?? '';

        $filename = trim($filename, ' .');

        return $filename !== '' ? $filename : 'downloaded_file';
    }
}
