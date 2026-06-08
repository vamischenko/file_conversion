<?php

declare(strict_types=1);

namespace FileConversion\Converters\Document;

use Dompdf\Dompdf;
use Dompdf\Options;
use FileConversion\Converters\AbstractConverter;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use League\CommonMark\CommonMarkConverter;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

final class MarkdownConverter extends AbstractConverter
{
    private const SOURCE_FORMATS = ['md'];
    private const TARGET_FORMATS = ['doc', 'docx', 'txt', 'pdf'];

    public function getSupportedSourceFormats(): array
    {
        return self::SOURCE_FORMATS;
    }

    public function getSupportedTargetFormats(): array
    {
        return self::TARGET_FORMATS;
    }

    protected function doConvert(
        string $sourcePath,
        string $targetPath,
        string $sourceFormat,
        string $targetFormat,
        ConversionOptions $options,
    ): ConversionResult {
        try {
            $content = file_get_contents($sourcePath);

            match ($targetFormat) {
                'doc'   => $this->toWord($content, $targetPath, 'Word2007'),
                'docx'  => $this->toWord($content, $targetPath, 'Word2007'),
                'txt'   => $this->toTxt($content, $targetPath),
                'pdf'   => $this->toPdf($content, $targetPath, $options),
                default => throw ConversionException::unsupportedConversion($sourceFormat, $targetFormat),
            };

            return ConversionResult::success(
                outputPath: $targetPath,
                sourceFormat: $sourceFormat,
                targetFormat: $targetFormat,
            );
        } catch (ConversionException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ConversionException::conversionFailed($sourceFormat, $targetFormat, $e->getMessage());
        }
    }

    private function toTxt(string $markdown, string $targetPath): void
    {
        // Strip markdown syntax to plain text
        $text = $markdown;
        $text = preg_replace('/^#{1,6}\s+/m', '', $text);
        $text = preg_replace('/\*\*(.+?)\*\*/s', '$1', $text);
        $text = preg_replace('/\*(.+?)\*/s', '$1', $text);
        $text = preg_replace('/`{3}.*?`{3}/s', '', $text);
        $text = preg_replace('/`(.+?)`/', '$1', $text);
        $text = preg_replace('/\[(.+?)\]\(.+?\)/', '$1', $text);
        $text = preg_replace('/!\[.*?\]\(.+?\)/', '', $text);
        $text = preg_replace('/^[\-\*]\s+/m', '• ', $text);
        $text = preg_replace('/^\d+\.\s+/m', '', $text);
        $text = preg_replace('/^>\s?/m', '', $text);
        $text = preg_replace('/[-_*]{3,}/', '---', $text);

        file_put_contents($targetPath, $text);
    }

    private function toWord(string $markdown, string $targetPath, string $writerType): void
    {
        $html     = $this->markdownToHtml($markdown);
        $phpWord  = new PhpWord();
        $section  = $phpWord->addSection();

        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html, false, false);

        $writer = IOFactory::createWriter($phpWord, $writerType);
        $writer->save($targetPath);
    }

    private function toPdf(string $markdown, string $targetPath, ConversionOptions $options): void
    {
        $html    = $this->markdownToHtml($markdown);
        $wrapped = $this->wrapHtml($html);

        $domOptions = new Options();
        $domOptions->set('isHtml5ParserEnabled', true);
        $domOptions->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($domOptions);
        $dompdf->loadHtml($wrapped);
        $dompdf->setPaper(
            $options->get('paper_size', 'A4'),
            $options->get('orientation', 'portrait'),
        );
        $dompdf->render();

        file_put_contents($targetPath, $dompdf->output());
    }

    private function markdownToHtml(string $markdown): string
    {
        $converter = new CommonMarkConverter([
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return $converter->convert($markdown)->getContent();
    }

    private function wrapHtml(string $body): string
    {
        return <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 12pt; line-height: 1.6; margin: 40px; }
                h1, h2, h3, h4, h5, h6 { margin-top: 1em; }
                pre { background: #f4f4f4; padding: 10px; overflow: auto; }
                code { font-family: monospace; }
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #ccc; padding: 6px 10px; }
            </style>
        </head>
        <body>{$body}</body>
        </html>
        HTML;
    }
}
