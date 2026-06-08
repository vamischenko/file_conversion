<?php

declare(strict_types=1);

namespace FileConversion\Support;

use FileConversion\Contracts\ConverterFactoryInterface;
use FileConversion\Contracts\ConverterInterface;
use FileConversion\Exceptions\ConversionException;

final class ConverterRegistry implements ConverterFactoryInterface
{
    /** @var list<ConverterInterface> */
    private array $converters = [];

    public function register(ConverterInterface $converter): self
    {
        $this->converters[] = $converter;
        return $this;
    }

    public function make(string $sourceFormat, string $targetFormat): ConverterInterface
    {
        $source = strtolower($sourceFormat);
        $target = strtolower($targetFormat);

        foreach ($this->converters as $converter) {
            if ($converter->supports($source, $target)) {
                return $converter;
            }
        }

        throw ConversionException::unsupportedConversion($source, $target);
    }

    public function has(string $sourceFormat, string $targetFormat): bool
    {
        $source = strtolower($sourceFormat);
        $target = strtolower($targetFormat);

        foreach ($this->converters as $converter) {
            if ($converter->supports($source, $target)) {
                return true;
            }
        }

        return false;
    }

    /** @return array<array{from: string, to: string}> */
    public function getSupportedConversions(): array
    {
        $conversions = [];

        foreach ($this->converters as $converter) {
            foreach ($converter->getSupportedSourceFormats() as $from) {
                foreach ($converter->getSupportedTargetFormats() as $to) {
                    $conversions[] = ['from' => $from, 'to' => $to];
                }
            }
        }

        return $conversions;
    }
}
