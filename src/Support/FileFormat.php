<?php

declare(strict_types=1);

namespace FileConversion\Support;

enum FileFormat: string
{
    // Images
    case JPEG = 'jpeg';
    case JPG  = 'jpg';
    case PNG  = 'png';
    case GIF  = 'gif';
    case WEBP = 'webp';
    case BMP  = 'bmp';
    case TIFF = 'tiff';
    case TIF  = 'tif';
    case SVG  = 'svg';
    case ICO  = 'ico';
    case AVIF = 'avif';

    // Spreadsheets
    case XLS  = 'xls';
    case XLSX = 'xlsx';
    case CSV  = 'csv';

    // Documents
    case PDF  = 'pdf';
    case DOC  = 'doc';
    case DOCX = 'docx';
    case TXT  = 'txt';
    case MD   = 'md';

    // Presentations
    case PPT  = 'ppt';
    case PPTX = 'pptx';

    public static function fromExtension(string $extension): self
    {
        $ext = strtolower(ltrim($extension, '.'));
        return self::from($ext);
    }

    public static function fromPath(string $path): self
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return self::from($ext);
    }

    public function isImage(): bool
    {
        return in_array($this, [
            self::JPEG, self::JPG, self::PNG, self::GIF,
            self::WEBP, self::BMP, self::TIFF, self::TIF,
            self::SVG, self::ICO, self::AVIF,
        ]);
    }

    public function isSpreadsheet(): bool
    {
        return in_array($this, [self::XLS, self::XLSX, self::CSV]);
    }

    public function isDocument(): bool
    {
        return in_array($this, [self::PDF, self::DOC, self::DOCX, self::TXT, self::MD]);
    }

    public function isPresentation(): bool
    {
        return in_array($this, [self::PPT, self::PPTX]);
    }

    public function getMimeType(): string
    {
        return match($this) {
            self::JPEG, self::JPG  => 'image/jpeg',
            self::PNG              => 'image/png',
            self::GIF              => 'image/gif',
            self::WEBP             => 'image/webp',
            self::BMP              => 'image/bmp',
            self::TIFF, self::TIF  => 'image/tiff',
            self::SVG              => 'image/svg+xml',
            self::ICO              => 'image/x-icon',
            self::AVIF             => 'image/avif',
            self::XLS              => 'application/vnd.ms-excel',
            self::XLSX             => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            self::CSV              => 'text/csv',
            self::PDF              => 'application/pdf',
            self::DOC              => 'application/msword',
            self::DOCX             => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            self::TXT              => 'text/plain',
            self::MD               => 'text/markdown',
            self::PPT              => 'application/vnd.ms-powerpoint',
            self::PPTX             => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        };
    }
}
