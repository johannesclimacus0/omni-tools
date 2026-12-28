<?php

declare(strict_types=1);

use OmniTools\Modules\Homework\Application\DTO\ArchiveEntryDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\TemporaryFileCleaner;
use OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Archive\ZipArchiveBuilder;
use Random\Engine\Mt19937;
use Random\Randomizer;

require __DIR__.'/../vendor/autoload.php';

[, $directory, $files, $kib] = $argv;
$random = new Randomizer(new Mt19937(42));
$entries = [];
for ($i = 1; $i <= $files; $i++) {
    $name = sprintf('answer-%03d.txt', $i);
    $path = "$directory/$name";
    $data = '';
    for ($offset = 0; $offset < $kib; $offset += 1024) {
        $size = min(1024, $kib - $offset) * 1024;
        if ($i % 2 === 0) {
            $data .= $random->getBytes($size);

            continue;
        }

        $text = '';
        while (strlen($text) < $size) {
            $a = $random->getInt(1, 9999);
            $b = $random->getInt(1, 9999);
            $sum = $a + $b;
            $text .= "I meow $a and $b and meow $sum. I meow by meow $b from $sum.\n";
        }
        $data .= substr($text, 0, $size);
    }
    if (file_put_contents($path, $data) !== strlen($data)) {
        throw new RuntimeException('Failed to write input');
    }
    unset($data);
    $entries[] = new ArchiveEntryDTO($path, $name);
}
$builder = new ZipArchiveBuilder(new class implements TemporaryFileCleaner
{
    public function delete(string $path): void
    {
        unlink($path);
    }
});
echo "ready\n";
while (($command = fgets(STDIN)) !== false) {
    $start = hrtime(true);
    $archive = $builder->build($entries, 'benchmark.zip');
    $ms = (hrtime(true) - $start) / 1e6;
    if (trim($command) === 'verify') {
        copy($archive->path, $directory.'.php.zip');
    }
    unlink($archive->path);
    printf("%.6f,%d\n", $ms, $archive->size);
}
