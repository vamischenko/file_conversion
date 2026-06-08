<?php

declare(strict_types=1);

namespace FileConversion\Converters;

use FileConversion\Contracts\ConverterInterface;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use FileConversion\Support\FileFormat;

abstract class AbstractConverter implements ConverterInterface
{
    public function supports(string $sourceFormat, string $targetFormat): bool
    {
        $source = strtolower($sourceFormat);
        $target = strtolower($targetFormat);

        return in_array($source, $this->getSupportedSourceFormats(), true)
            && in_array($target, $this->getSupportedTargetFormats(), true);
    }

    public function convert(string $sourcePath, string $targetPath, ConversionOptions $options): ConversionResult
    {
        $this->validateSourceFile($sourcePath);
        $this->ensureOutputDirectory($targetPath);

        $sourceFormat = FileFormat::fromPath($sourcePath)->value;
        $targetFormat = FileFormat::fromPath($targetPath)->value;

        if (!$this->supports($sourceFormat, $targetFormat)) {
            throw ConversionException::unsupportedConversion($sourceFormat, $targetFormat);
        }

        return $this->doConvert($sourcePath, $targetPath, $sourceFormat, $targetFormat, $options);
    }

    abstract protected function doConvert(
        string $sourcePath,
        string $targetPath,
        string $sourceFormat,
        string $targetFormat,
        ConversionOptions $options,
    ): ConversionResult;

    protected function validateSourceFile(string $path): void
    {
        if (!file_exists($path)) {
            throw ConversionException::sourceFileNotFound($path);
        }

        if (!is_readable($path)) {
            throw ConversionException::sourceFileNotReadable($path);
        }
    }

    protected function ensureOutputDirectory(string $targetPath): void
    {
        $dir = dirname($targetPath);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!is_writable($dir)) {
            throw ConversionException::outputDirectoryNotWritable($dir);
        }
    }
}
