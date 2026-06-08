<?php

declare(strict_types=1);

namespace FileConversion\Support;

final class ConversionResult
{
    private function __construct(
        private readonly bool $success,
        private readonly string $outputPath,
        private readonly string $sourceFormat,
        private readonly string $targetFormat,
        private readonly ?string $error = null,
        private readonly array $metadata = [],
    ) {}

    public static function success(
        string $outputPath,
        string $sourceFormat,
        string $targetFormat,
        array $metadata = [],
    ): self {
        return new self(
            success: true,
            outputPath: $outputPath,
            sourceFormat: $sourceFormat,
            targetFormat: $targetFormat,
            metadata: $metadata,
        );
    }

    public static function failure(
        string $sourceFormat,
        string $targetFormat,
        string $error,
        string $outputPath = '',
    ): self {
        return new self(
            success: false,
            outputPath: $outputPath,
            sourceFormat: $sourceFormat,
            targetFormat: $targetFormat,
            error: $error,
        );
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function isFailure(): bool
    {
        return !$this->success;
    }

    public function getOutputPath(): string
    {
        return $this->outputPath;
    }

    public function getSourceFormat(): string
    {
        return $this->sourceFormat;
    }

    public function getTargetFormat(): string
    {
        return $this->targetFormat;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }

    public function getMeta(string $key, mixed $default = null): mixed
    {
        return $this->metadata[$key] ?? $default;
    }
}
