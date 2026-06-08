<?php

declare(strict_types=1);

namespace FileConversion\Converters\Image;

use FileConversion\Converters\AbstractConverter;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;

final class ImageConverter extends AbstractConverter
{
    private const SUPPORTED_FORMATS = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'bmp', 'tiff', 'tif', 'avif'];

    private ImageManager $manager;

    public function __construct(?ImageManager $manager = null)
    {
        $this->manager = $manager ?? $this->createDefaultManager();
    }

    public function getSupportedSourceFormats(): array
    {
        return self::SUPPORTED_FORMATS;
    }

    public function getSupportedTargetFormats(): array
    {
        return self::SUPPORTED_FORMATS;
    }

    protected function doConvert(
        string $sourcePath,
        string $targetPath,
        string $sourceFormat,
        string $targetFormat,
        ConversionOptions $options,
    ): ConversionResult {
        try {
            $image = $this->manager->read($sourcePath);

            $width  = $options->get('width');
            $height = $options->get('height');

            if ($width !== null || $height !== null) {
                $image = $image->scale(
                    width: $width,
                    height: $height,
                );
            }

            $quality  = (int) $options->get('quality', 90);
            $encoded  = $image->encodeByExtension($targetFormat, quality: $quality);

            $encoded->save($targetPath);

            return ConversionResult::success(
                outputPath: $targetPath,
                sourceFormat: $sourceFormat,
                targetFormat: $targetFormat,
                metadata: [
                    'width'  => $image->width(),
                    'height' => $image->height(),
                ],
            );
        } catch (\Throwable $e) {
            throw ConversionException::conversionFailed($sourceFormat, $targetFormat, $e->getMessage());
        }
    }

    private function createDefaultManager(): ImageManager
    {
        if (extension_loaded('imagick')) {
            return new ImageManager(new ImagickDriver());
        }

        if (extension_loaded('gd')) {
            return new ImageManager(new GdDriver());
        }

        throw ConversionException::missingDependency('gd or imagick', 'image conversion');
    }
}
