<?php

declare(strict_types=1);

namespace FileConversion\Bridges\Symfony;

use FileConversion\Bridges\Symfony\DependencyInjection\FileConversionExtension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class FileConversionBundle extends Bundle
{
    public function getContainerExtension(): ExtensionInterface
    {
        return new FileConversionExtension();
    }
}
