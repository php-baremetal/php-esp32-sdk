<?php

declare(strict_types=1);

namespace PhpBaremetal\Esp32\Tests;

use PhpBaremetal\Esp32\Files;
use PhpBaremetal\Esp32\Tests\Support\Plans;
use PHPUnit\Framework\TestCase;

final class FilesTest extends TestCase
{
    public function test_delete_tree_removes_files_and_folders(): void
    {
        $dir = Plans::tempDir();
        mkdir("{$dir}/tree/sub", 0755, true);
        file_put_contents("{$dir}/tree/sub/a.txt", 'a');
        file_put_contents("{$dir}/tree/b.txt", 'b');
        chmod("{$dir}/tree/b.txt", 0444);

        Files::deleteTree("{$dir}/tree");

        self::assertDirectoryDoesNotExist("{$dir}/tree");
    }

    public function test_delete_tree_does_not_touch_what_a_link_points_to(): void
    {
        $dir = Plans::tempDir();
        mkdir("{$dir}/outside", 0755);
        file_put_contents("{$dir}/outside/kept.txt", 'kept');
        chmod("{$dir}/outside/kept.txt", 0644);
        mkdir("{$dir}/tree", 0755);
        symlink("{$dir}/outside", "{$dir}/tree/dir-link");
        symlink("{$dir}/outside/kept.txt", "{$dir}/tree/file-link");

        Files::deleteTree("{$dir}/tree");
        clearstatcache();

        self::assertDirectoryDoesNotExist("{$dir}/tree");
        self::assertSame(0755, fileperms("{$dir}/outside") & 0777);
        self::assertSame(0644, fileperms("{$dir}/outside/kept.txt") & 0777);
        self::assertSame('kept', file_get_contents("{$dir}/outside/kept.txt"));
    }
}
