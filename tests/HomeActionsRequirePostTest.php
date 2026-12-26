<?php

declare(strict_types=1);

namespace Tests\FSDK;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * fsdk_home borra tablas y genera datos: el core sólo valida CSRF en POST, así
 * que ninguna acción puede leerse de la URL.
 */
final class HomeActionsRequirePostTest extends TestCase
{
    #[Test]
    public function noActionIsReadFromTheQueryString(): void
    {
        $source = (string) file_get_contents(__DIR__ . '/../controller/fsdk_home.php');

        $this->assertDoesNotMatchRegularExpression('/\$_(GET|REQUEST)\b|INPUT_GET|fs_filter_input_req/', $source);
    }

    #[Test]
    public function theViewHasNoActionLinks(): void
    {
        $view = (string) file_get_contents(__DIR__ . '/../view/fsdk_home.html.twig');

        $this->assertDoesNotMatchRegularExpression('/&(gdp|clean_plugin_tables)=/', $view);
    }
}
