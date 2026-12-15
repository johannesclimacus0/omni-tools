<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use OmniTools\Modules\Homework\Application\DTO\DownloadedFileDTO;

interface FileDownloader
{
    public function download(string $url): DownloadedFileDTO;
}
