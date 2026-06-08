<?php

declare(strict_types=1);

namespace FileConversion\Support;

final class ConversionOptions
{
    private array $options;

    private function __construct(array $options = [])
    {
        $this->options = $options;
    }

    public static function make(array $options = []): self
    {
        return new self($options);
    }

    public static function defaults(): self
    {
        return new self();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->options[$key] ?? $default;
    }

    public function with(string $key, mixed $value): self
    {
        $clone = clone $this;
        $clone->options[$key] = $value;
        return $clone;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->options);
    }

    public function toArray(): array
    {
        return $this->options;
    }

    // Image options
    public function quality(int $quality): self
    {
        return $this->with('quality', max(1, min(100, $quality)));
    }

    public function width(?int $width): self
    {
        return $this->with('width', $width);
    }

    public function height(?int $height): self
    {
        return $this->with('height', $height);
    }

    // PDF options
    public function paperSize(string $size): self
    {
        return $this->with('paper_size', $size);
    }

    public function orientation(string $orientation): self
    {
        return $this->with('orientation', $orientation);
    }

    // Spreadsheet options
    public function delimiter(string $delimiter): self
    {
        return $this->with('delimiter', $delimiter);
    }

    public function sheetIndex(int $index): self
    {
        return $this->with('sheet_index', $index);
    }

    public function encoding(string $encoding): self
    {
        return $this->with('encoding', $encoding);
    }
}
