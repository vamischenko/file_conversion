<?php

declare(strict_types=1);

namespace FileConversion\Bridges\Yii2;

use FileConversion\ConversionManager;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use yii\base\Component;

/**
 * Yii2 component wrapping ConversionManager.
 *
 * Register in config/main.php:
 *
 *   'components' => [
 *       'fileConversion' => [
 *           'class' => \FileConversion\Bridges\Yii2\FileConversionComponent::class,
 *       ],
 *   ],
 *
 * Usage: Yii::$app->fileConversion->convert($src, $dst)
 */
final class FileConversionComponent extends Component
{
    private ConversionManager $manager;

    public function init(): void
    {
        parent::init();
        $this->manager = new ConversionManager();
    }

    public function convert(
        string $sourcePath,
        string $targetPath,
        ?ConversionOptions $options = null,
    ): ConversionResult {
        return $this->manager->convert($sourcePath, $targetPath, $options);
    }

    public function convertExplicit(
        string $sourcePath,
        string $targetPath,
        string $sourceFormat,
        string $targetFormat,
        ?ConversionOptions $options = null,
    ): ConversionResult {
        return $this->manager->convertExplicit($sourcePath, $targetPath, $sourceFormat, $targetFormat, $options);
    }

    public function canConvert(string $sourceFormat, string $targetFormat): bool
    {
        return $this->manager->canConvert($sourceFormat, $targetFormat);
    }

    /** @return array<array{from: string, to: string}> */
    public function getSupportedConversions(): array
    {
        return $this->manager->getSupportedConversions();
    }

    public function getManager(): ConversionManager
    {
        return $this->manager;
    }
}
