<?php

declare(strict_types=1);

namespace FileConversion\Bridges\Laravel\Facades;

use FileConversion\ConversionManager;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use Illuminate\Support\Facades\Facade;

/**
 * @method static ConversionResult convert(string $sourcePath, string $targetPath, ?ConversionOptions $options = null)
 * @method static ConversionResult convertExplicit(string $sourcePath, string $targetPath, string $sourceFormat, string $targetFormat, ?ConversionOptions $options = null)
 * @method static bool canConvert(string $sourceFormat, string $targetFormat)
 * @method static array getSupportedConversions()
 *
 * @see ConversionManager
 */
final class FileConverter extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'file_conversion';
    }
}
