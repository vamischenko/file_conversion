<?php

declare(strict_types=1);

namespace FileConversion\Contracts;

use FileConversion\Support\ConversionResult;
use FileConversion\Support\ConversionOptions;

interface ConverterInterface
{
    public function convert(string $sourcePath, string $targetPath, ConversionOptions $options): ConversionResult;

    public function supports(string $sourceFormat, string $targetFormat): bool;

    /** @return array<string> */
    public function getSupportedSourceFormats(): array;

    /** @return array<string> */
    public function getSupportedTargetFormats(): array;
}
