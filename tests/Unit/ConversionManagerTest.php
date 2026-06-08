<?php

declare(strict_types=1);

namespace FileConversion\Tests\Unit;

use FileConversion\ConversionManager;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use PHPUnit\Framework\TestCase;

final class ConversionManagerTest extends TestCase
{
    private ConversionManager $manager;

    protected function setUp(): void
    {
        $this->manager = new ConversionManager();
    }

    public function testCanConvertSupportedFormats(): void
    {
        $this->assertTrue($this->manager->canConvert('jpeg', 'png'));
        $this->assertTrue($this->manager->canConvert('png', 'webp'));
        $this->assertTrue($this->manager->canConvert('xlsx', 'csv'));
        $this->assertTrue($this->manager->canConvert('csv', 'pdf'));
        $this->assertTrue($this->manager->canConvert('md', 'pdf'));
        $this->assertTrue($this->manager->canConvert('txt', 'docx'));
        $this->assertTrue($this->manager->canConvert('pptx', 'pdf'));
    }

    public function testCannotConvertUnsupportedFormats(): void
    {
        $this->assertFalse($this->manager->canConvert('pdf', 'docx'));
        $this->assertFalse($this->manager->canConvert('jpeg', 'pdf'));
        $this->assertFalse($this->manager->canConvert('pptx', 'xlsx'));
    }

    public function testGetSupportedConversionsReturnsArray(): void
    {
        $conversions = $this->manager->getSupportedConversions();
        $this->assertIsArray($conversions);
        $this->assertNotEmpty($conversions);

        foreach ($conversions as $conversion) {
            $this->assertArrayHasKey('from', $conversion);
            $this->assertArrayHasKey('to', $conversion);
        }
    }

    public function testConvertThrowsExceptionForMissingSourceFile(): void
    {
        $this->expectException(ConversionException::class);
        $this->manager->convert('/nonexistent/file.jpg', '/tmp/output.png');
    }

    public function testConvertThrowsExceptionForUnsupportedConversion(): void
    {
        $this->expectException(ConversionException::class);

        $tmpFile = tempnam(sys_get_temp_dir(), 'test_') . '.pdf';
        file_put_contents($tmpFile, 'dummy');

        try {
            $this->manager->convert($tmpFile, '/tmp/output.docx');
        } finally {
            @unlink($tmpFile);
        }
    }
}
