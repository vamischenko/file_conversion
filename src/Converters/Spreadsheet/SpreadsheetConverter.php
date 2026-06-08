<?php

declare(strict_types=1);

namespace FileConversion\Converters\Spreadsheet;

use Dompdf\Dompdf;
use Dompdf\Options;
use FileConversion\Converters\AbstractConverter;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Html;

final class SpreadsheetConverter extends AbstractConverter
{
    private const SOURCE_FORMATS = ['xls', 'xlsx', 'csv'];
    private const TARGET_FORMATS = ['xls', 'xlsx', 'csv', 'pdf', 'txt', 'md'];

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
            $spreadsheet = $this->loadSpreadsheet($sourcePath, $sourceFormat, $options);

            match ($targetFormat) {
                'xlsx'  => $this->writeXlsx($spreadsheet, $targetPath),
                'xls'   => $this->writeXls($spreadsheet, $targetPath),
                'csv'   => $this->writeCsv($spreadsheet, $targetPath, $options),
                'pdf'   => $this->writePdf($spreadsheet, $targetPath, $options),
                'txt'   => $this->writeTxt($spreadsheet, $targetPath, $options),
                'md'    => $this->writeMd($spreadsheet, $targetPath, $options),
                default => throw ConversionException::unsupportedConversion($sourceFormat, $targetFormat),
            };

            return ConversionResult::success(
                outputPath: $targetPath,
                sourceFormat: $sourceFormat,
                targetFormat: $targetFormat,
                metadata: [
                    'sheet_count' => $spreadsheet->getSheetCount(),
                    'active_sheet' => $spreadsheet->getActiveSheet()->getTitle(),
                ],
            );
        } catch (ConversionException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ConversionException::conversionFailed($sourceFormat, $targetFormat, $e->getMessage());
        }
    }

    private function loadSpreadsheet(string $path, string $format, ConversionOptions $options): Spreadsheet
    {
        if ($format === 'csv') {
            $reader = IOFactory::createReader('Csv');
            $reader->setDelimiter($options->get('delimiter', ','));
            $reader->setInputEncoding($options->get('encoding', 'UTF-8'));
        } else {
            $reader = IOFactory::createReaderForFile($path);
        }

        $spreadsheet = $reader->load($path);
        $sheetIndex  = (int) $options->get('sheet_index', 0);
        $spreadsheet->setActiveSheetIndex($sheetIndex);

        return $spreadsheet;
    }

    private function writeXlsx(Spreadsheet $spreadsheet, string $targetPath): void
    {
        (new Xlsx($spreadsheet))->save($targetPath);
    }

    private function writeXls(Spreadsheet $spreadsheet, string $targetPath): void
    {
        (new Xls($spreadsheet))->save($targetPath);
    }

    private function writeCsv(Spreadsheet $spreadsheet, string $targetPath, ConversionOptions $options): void
    {
        $writer = new Csv($spreadsheet);
        $writer->setDelimiter($options->get('delimiter', ','));
        $writer->setEnclosure('"');
        $writer->setLineEnding("\r\n");
        $writer->setUseBOM(true);
        $writer->save($targetPath);
    }

    private function writePdf(Spreadsheet $spreadsheet, string $targetPath, ConversionOptions $options): void
    {
        $htmlWriter = new Html($spreadsheet);
        $html       = $htmlWriter->generateHTMLAll();

        $dompdf = $this->createDompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper(
            $options->get('paper_size', 'A4'),
            $options->get('orientation', 'landscape'),
        );
        $dompdf->render();

        file_put_contents($targetPath, $dompdf->output());
    }

    private function writeTxt(Spreadsheet $spreadsheet, string $targetPath, ConversionOptions $options): void
    {
        $sheet     = $spreadsheet->getActiveSheet();
        $delimiter = $options->get('delimiter', "\t");
        $lines     = [];

        foreach ($sheet->getRowIterator() as $row) {
            $cells = [];
            foreach ($row->getCellIterator() as $cell) {
                $cells[] = (string) $cell->getFormattedValue();
            }
            $lines[] = implode($delimiter, $cells);
        }

        file_put_contents($targetPath, implode(PHP_EOL, $lines));
    }

    private function writeMd(Spreadsheet $spreadsheet, string $targetPath, ConversionOptions $options): void
    {
        $sheet = $spreadsheet->getActiveSheet();
        $rows  = [];

        foreach ($sheet->getRowIterator() as $index => $row) {
            $cells = [];
            foreach ($row->getCellIterator() as $cell) {
                $value   = (string) $cell->getFormattedValue();
                $cells[] = str_replace('|', '\|', $value);
            }
            $rows[] = $cells;
        }

        if (empty($rows)) {
            file_put_contents($targetPath, '');
            return;
        }

        $colCount  = max(array_map('count', $rows));
        $md        = [];

        $header    = array_shift($rows);
        $header    = array_pad($header, $colCount, '');
        $md[]      = '| ' . implode(' | ', $header) . ' |';
        $md[]      = '| ' . implode(' | ', array_fill(0, $colCount, '---')) . ' |';

        foreach ($rows as $row) {
            $row  = array_pad($row, $colCount, '');
            $md[] = '| ' . implode(' | ', $row) . ' |';
        }

        file_put_contents($targetPath, implode(PHP_EOL, $md));
    }

    private function createDompdf(ConversionOptions $options): Dompdf
    {
        $domOptions = new Options();
        $domOptions->set('isHtml5ParserEnabled', true);
        $domOptions->set('isRemoteEnabled', false);

        return new Dompdf($domOptions);
    }
}
