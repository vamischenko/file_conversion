<?php

declare(strict_types=1);

namespace FileConversion\Exceptions;

use RuntimeException;

class ConversionException extends RuntimeException
{
    public static function unsupportedConversion(string $from, string $to): self
    {
        return new self("Conversion from '{$from}' to '{$to}' is not supported.");
    }

    public static function sourceFileNotFound(string $path): self
    {
        return new self("Source file not found: '{$path}'.");
    }

    public static function sourceFileNotReadable(string $path): self
    {
        return new self("Source file is not readable: '{$path}'.");
    }

    public static function outputDirectoryNotWritable(string $path): self
    {
        return new self("Output directory is not writable: '{$path}'.");
    }

    public static function conversionFailed(string $from, string $to, string $reason): self
    {
        return new self("Conversion from '{$from}' to '{$to}' failed: {$reason}");
    }

    public static function invalidFormat(string $format): self
    {
        return new self("Unknown or unsupported file format: '{$format}'.");
    }

    public static function missingDependency(string $dependency, string $feature): self
    {
        return new self("Missing dependency '{$dependency}' required for {$feature}. Install it via composer.");
    }
}
