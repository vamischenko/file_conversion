<?php

declare(strict_types=1);

namespace FileConversion\Tests\Unit;

use FileConversion\Support\ConversionOptions;
use PHPUnit\Framework\TestCase;

final class ConversionOptionsTest extends TestCase
{
    public function testDefaultsAreEmpty(): void
    {
        $options = ConversionOptions::defaults();
        $this->assertSame([], $options->toArray());
    }

    public function testMakeWithOptions(): void
    {
        $options = ConversionOptions::make(['quality' => 80]);
        $this->assertSame(80, $options->get('quality'));
    }

    public function testWithIsImmutable(): void
    {
        $original = ConversionOptions::defaults();
        $modified = $original->with('quality', 80);

        $this->assertNotSame($original, $modified);
        $this->assertNull($original->get('quality'));
        $this->assertSame(80, $modified->get('quality'));
    }

    public function testFluentMethods(): void
    {
        $options = ConversionOptions::defaults()
            ->quality(75)
            ->width(800)
            ->height(600)
            ->paperSize('Letter')
            ->orientation('landscape')
            ->delimiter(';');

        $this->assertSame(75, $options->get('quality'));
        $this->assertSame(800, $options->get('width'));
        $this->assertSame(600, $options->get('height'));
        $this->assertSame('Letter', $options->get('paper_size'));
        $this->assertSame('landscape', $options->get('orientation'));
        $this->assertSame(';', $options->get('delimiter'));
    }

    public function testQualityIsClamped(): void
    {
        $this->assertSame(1, ConversionOptions::defaults()->quality(-10)->get('quality'));
        $this->assertSame(100, ConversionOptions::defaults()->quality(200)->get('quality'));
        $this->assertSame(50, ConversionOptions::defaults()->quality(50)->get('quality'));
    }
}
