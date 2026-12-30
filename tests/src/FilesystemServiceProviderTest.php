<?php

namespace Nip\Filesystem\Tests;

use Nip\Config\Config;
use Nip\Container\Container;
use Nip\Filesystem\Filesystem;
use Nip\Filesystem\FilesystemManager;
use Nip\Filesystem\FilesystemServiceProvider;

/**
 * Class FilesystemServiceProviderTest
 * @package Nip\Filesystem\Tests
 */
class FilesystemServiceProviderTest extends AbstractTest
{
    public function testBootWithoutConfiguration()
    {
        $config = new Config([]);
        Container::getInstance()->set('config', $config);

        self::assertFalse(defined('UPLOADS_PATH'));
        (new FilesystemServiceProvider())->boot();
        self::assertFalse($config->has('filesystems'));

        define('UPLOADS_PATH', sys_get_temp_dir());
        (new FilesystemServiceProvider())->boot();
        self::assertSame(sys_get_temp_dir(), $config->get('filesystems.disks.local.root'));
    }

    public function testRegister()
    {
        $provider = new FilesystemServiceProvider();
        $provider->initContainer();
        $provider->register();

        $filesystem = $provider->getContainer()->get('files');
        self::assertInstanceOf(Filesystem::class, $filesystem);

        $filesystemManager = $provider->getContainer()->get('filesystem');
        self::assertInstanceOf(FilesystemManager::class, $filesystemManager);
    }
}
