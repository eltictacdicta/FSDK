<?php

declare(strict_types=1);

namespace Tests\FSDK;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

require_once FS_FOLDER . '/base/fs_controller.php';
require_once FS_FOLDER . '/model/fs_page.php';

final class AdminOnlyTest extends TestCase
{
    #[Test]
    #[DataProvider('pages')]
    public function everyPageIsDeclaredAdminOnly(string $page): void
    {
        require_once dirname(__DIR__) . '/controller/' . $page . '.php';

        $this->assertTrue(\fs_page::is_admin_only_class($page));
    }

    /**
     * Análisis estático a propósito: ejecutar private_core() podría borrar tablas.
     */
    #[Test]
    public function homeChecksTheAdminFlagBeforeAnyAction(): void
    {
        $source = (string) file_get_contents(dirname(__DIR__) . '/controller/fsdk_home.php');
        $guard = strpos($source, 'if (!$this->user->admin)');

        $this->assertNotFalse($guard);
        $this->assertLessThan(strpos($source, '$_POST'), $guard);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function pages(): array
    {
        $pages = [];
        foreach (glob(dirname(__DIR__) . '/controller/*.php') as $file) {
            $pages[basename($file, '.php')] = [basename($file, '.php')];
        }

        return $pages;
    }
}
