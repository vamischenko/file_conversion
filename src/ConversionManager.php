<?php

declare(strict_types=1);

namespace FileConversion;

use FileConversion\Contracts\ConverterFactoryInterface;
use FileConversion\Converters\Document\MarkdownConverter;
use FileConversion\Converters\Document\TxtConverter;
use FileConversion\Converters\Image\ImageConverter;
use FileConversion\Converters\Presentation\PresentationToPdfConverter;
use FileConversion\Converters\Spreadsheet\SpreadsheetConverter;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use FileConversion\Support\ConverterRegistry;
use FileConversion\Support\FileFormat;

final class ConversionManager
{
    private ConverterRegistry $registry;

    public function __construct(?ConverterFactoryInterface $factory = null)
    {
        if ($factory instanceof ConverterRegistry) {
            $this->registry = $factory;
        } else {
            $this->registry = self::createDefaultRegistry();
        }
    }

    /**
     * Convert a file from source path to target path.
     * Format is auto-detected from file extensions.
     */
    public function convert(
        string $sourcePath,
        string $targetPath,
        ?ConversionOptions $options = null,
    ): ConversionResult {
        $options = $options ?? ConversionOptions::defaults();

        try {
            $sourceFormat = FileFormat::fromPath($sourcePath)->value;
            $targetFormat = FileFormat::fromPath($targetPath)->value;
        } catch (\ValueError $e) {
            throw ConversionException::invalidFormat(pathinfo($sourcePath, PATHINFO_EXTENSION));
        }

        $converter = $this->registry->make($sourceFormat, $targetFormat);

        return $converter->convert($sourcePath, $targetPath, $options);
    }

    /**
     * Convert a file specifying formats explicitly (useful when extension differs from actual format).
     */
    public function convertExplicit(
        string $sourcePath,
        string $targetPath,
        string $sourceFormat,
        string $targetFormat,
        ?ConversionOptions $options = null,
    ): ConversionResult {
        $options   = $options ?? ConversionOptions::defaults();
        $converter = $this->registry->make(
            strtolower($sourceFormat),
            strtolower($targetFormat),
        );

        return $converter->convert($sourcePath, $targetPath, $options);
    }

    public function canConvert(string $sourceFormat, string $targetFormat): bool
    {
        return $this->registry->has(
            strtolower($sourceFormat),
            strtolower($targetFormat),
        );
    }

    /** @return array<array{from: string, to: string}> */
    public function getSupportedConversions(): array
    {
        return $this->registry->getSupportedConversions();
    }

    public function getRegistry(): ConverterRegistry
    {
        return $this->registry;
    }

    public static function createDefaultRegistry(): ConverterRegistry
    {
        return (new ConverterRegistry())
            ->register(new ImageConverter())
            ->register(new SpreadsheetConverter())
            ->register(new MarkdownConverter())
            ->register(new TxtConverter())
            ->register(new PresentationToPdfConverter());
    }
}
