<?php

declare(strict_types=1);

namespace PhpBaremetal\Esp32;

final class Files
{
    public static function deleteTree(string $path): void
    {
        if (is_link($path)) {
            // Never chmod a link: chmod follows it and would change its target, outside the tree being deleted.
            if (!@unlink($path)) {
                @rmdir($path);
            }
            return;
        }
        if (is_file($path)) {
            @chmod($path, 0666);
            @unlink($path);
            return;
        }
        if (!is_dir($path)) {
            return;
        }
        foreach (scandir($path) ?: [] as $entry) {
            if ($entry !== '.' && $entry !== '..') {
                self::deleteTree("{$path}/{$entry}");
            }
        }
        @rmdir($path);
    }
}
