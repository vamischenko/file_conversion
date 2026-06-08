<?php

declare(strict_types=1);

namespace FileConversion\Converters\Document;

use Dompdf\Dompdf;
use Dompdf\Options;
use FileConversion\Converters\AbstractConverter;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

final class TxtConverter extends AbstractConverter
{
    private const SOURCE_FORMATS = ['txt'];
    private const TARGET_FORMATS = ['doc', 'docx', 'md', 'pdf', 'xlsx', 'xls'];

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
                'md'    => $this->toMarkdown($content, $targetPath),
                'pdf'   => $this->toPdf($content, $targetPath, $options),
                'xlsx'  => $this->toSpreadsheet($content, $targetPath, 'xlsx', $options),
                'xls'   => $this->toSpreadsheet($content, $targetPath, 'xls', $options),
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

    private function toWord(string $content, string $targetPath, string $writerType): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        foreach (explode("\n", $content) as $line) {
            $section->addText(htmlspecialchars(rtrim($line)));
        }

        $writer = IOFactory::createWriter($phpWord, $writerType);
        $writer->save($targetPath);
    }

    private function toMarkdown(string $content, string $targetPath): void
    {
        // Wrap plain text in a markdown code block — preserves formatting
        $escaped = str_replace('`', '\`', $content);
        file_put_contents($targetPath, $escaped);
    }

    private function toPdf(string $content, string $targetPath, ConversionOptions $options): void
    {
        $escaped = nl2br(htmlspecialchars($content));
        $html    = <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; line-height: 1.5; margin: 40px; white-space: pre-wrap; }
            </style>
        </head>
        <body>{$escaped}</body>
        </html>
        HTML;

        $domOptions = new Options();
        $domOptions->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($domOptions);
        $dompdf->loadHtml($html);
        $dompdf->setPaper(
            $options->get('paper_size', 'A4'),
            $options->get('orientation', 'portrait'),
        );
        $dompdf->render();

        file_put_contents($targetPath, $dompdf->output());
    }

    private function toSpreadsheet(string $content, string $targetPath, string $format, ConversionOptions $options): void
    {
        $delimiter   = $options->get('delimiter', "\t");
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        $lines = explode("\n", $content);
        foreach ($lines as $rowIndex => $line) {
            $cells = explode($delimiter, rtrim($line));
            foreach ($cells as $colIndex => $value) {
                $sheet->setCellValueByColumnAndRow($colIndex + 1, $rowIndex + 1, $value);
            }
        }

        $writer = $format === 'xlsx' ? new Xlsx($spreadsheet) : new Xls($spreadsheet);
        $writer->save($targetPath);
    }
}
