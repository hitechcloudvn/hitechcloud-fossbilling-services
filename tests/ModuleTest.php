<?php

declare(strict_types=1);

namespace HiTechCloud\FOSSBilling\Module\Tests;

use HiTechCloud\FOSSBilling\Testing\ModuleTestCase;

/** Shared lifecycle suite (mock HTTP) run against this module's generated Service class. */
final class ModuleTest extends ModuleTestCase
{
    protected function serviceClass(): string
    {
        return \Box\Mod\Servicehitechcloudservices\Service::class;
    }

    public function testModuleFilesAreGenerated(): void
    {
        $dir = dirname(__DIR__) . '/src/Servicehitechcloudservices';
        $manifest = json_decode((string) file_get_contents($dir . '/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('servicehitechcloudservices', $manifest['id']);
        foreach (['admin/mod_servicehitechcloudservices_settings', 'admin/mod_servicehitechcloudservices_config', 'admin/mod_servicehitechcloudservices_manage', 'client/mod_servicehitechcloudservices_manage'] as $tpl) {
            $content = (string) file_get_contents($dir . '/templates/' . $tpl . '.html.twig');
            self::assertStringNotContainsString('{{GROUP}}', $content);
            self::assertStringNotContainsString('{servicehitechcloudservices}', $content);
        }
        self::assertSame('services', \Box\Mod\Servicehitechcloudservices\Service::GROUP);
    }
}
