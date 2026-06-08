<?php

declare(strict_types=1);

namespace FileConversion\Contracts;

interface ConverterFactoryInterface
{
    public function make(string $sourceFormat, string $targetFormat): ConverterInterface;

    public function has(string $sourceFormat, string $targetFormat): bool;
}
