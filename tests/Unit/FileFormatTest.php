<?php

declare(strict_types=1);

namespace FileConversion\Tests\Unit;

use FileConversion\Support\FileFormat;
use PHPUnit\Framework\TestCase;

final class FileFormatTest extends TestCase
{
    public function testFromPath(): void
    {
        $this->assertSame(FileFormat::PNG, FileFormat::fromPath('/path/to/image.png'));
        $this->assertSame(FileFormat::XLSX, FileFormat::fromPath('/path/to/file.xlsx'));
        $this->assertSame(FileFormat::PDF, FileFormat::fromPath('/path/to/doc.pdf'));
    }

    public function testFromExtension(): void
    {
        $this->assertSame(FileFormat::JPEG, FileFormat::fromExtension('jpeg'));
        $this->assertSame(FileFormat::JPEG, FileFormat::fromExtension('.jpeg'));
        $this->assertSame(FileFormat::JPEG, FileFormat::fromExtension('JPEG'));
    }

    public function testIsImage(): void
    {
        $this->assertTrue(FileFormat::PNG->isImage());
        $this->assertTrue(FileFormat::JPEG->isImage());
        $this->assertTrue(FileFormat::WEBP->isImage());
        $this->assertFalse(FileFormat::PDF->isImage());
        $this->assertFalse(FileFormat::XLSX->isImage());
    }

    public function testIsSpreadsheet(): void
    {
        $this->assertTrue(FileFormat::XLS->isSpreadsheet());
        $this->assertTrue(FileFormat::XLSX->isSpreadsheet());
        $this->assertTrue(FileFormat::CSV->isSpreadsheet());
        $this->assertFalse(FileFormat::PDF->isSpreadsheet());
    }

    public function testIsDocument(): void
    {
        $this->assertTrue(FileFormat::PDF->isDocument());
        $this->assertTrue(FileFormat::DOCX->isDocument());
        $this->assertTrue(FileFormat::TXT->isDocument());
        $this->assertTrue(FileFormat::MD->isDocument());
        $this->assertFalse(FileFormat::XLSX->isDocument());
    }

    public function testIsPresentation(): void
    {
        $this->assertTrue(FileFormat::PPT->isPresentation());
        $this->assertTrue(FileFormat::PPTX->isPresentation());
        $this->assertFalse(FileFormat::PDF->isPresentation());
    }

    public function testMimeTypes(): void
    {
        $this->assertSame('image/png', FileFormat::PNG->getMimeType());
        $this->assertSame('application/pdf', FileFormat::PDF->getMimeType());
        $this->assertSame('text/csv', FileFormat::CSV->getMimeType());
    }
}
