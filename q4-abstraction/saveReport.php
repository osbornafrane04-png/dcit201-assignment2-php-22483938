<?php
// Afrane Osborn | 22483938 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $content = $e->export($rows);
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $content . PHP_EOL);
    return 'output/' . $basename . '.' . $e->getFileExtension();
}