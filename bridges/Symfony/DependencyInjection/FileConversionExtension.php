<?php

declare(strict_types=1);

namespace FileConversion\Bridges\Symfony\DependencyInjection;

use FileConversion\ConversionManager;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

final class FileConversionExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $container->register(ConversionManager::class)
            ->setPublic(true)
            ->setLazy(false);
    }

    public function getAlias(): string
    {
        return 'file_conversion';
    }
}
