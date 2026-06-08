<?php

declare(strict_types=1);

namespace FileConversion\Converters\Presentation;

use Dompdf\Dompdf;
use Dompdf\Options;
use FileConversion\Converters\AbstractConverter;
use FileConversion\Exceptions\ConversionException;
use FileConversion\Support\ConversionOptions;
use FileConversion\Support\ConversionResult;
use PhpOffice\PhpPresentation\IOFactory;
use PhpOffice\PhpPresentation\Shape\RichText;

final class PresentationToPdfConverter extends AbstractConverter
{
    private const SOURCE_FORMATS = ['ppt', 'pptx'];
    private const TARGET_FORMATS = ['pdf'];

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
            $readerType   = $sourceFormat === 'ppt' ? 'PowerPoint97' : 'PowerPoint2007';
            $reader       = IOFactory::createReader($readerType);
            $presentation = $reader->load($sourcePath);

            $html         = $this->presentationToHtml($presentation);

            $domOptions   = new Options();
            $domOptions->set('isHtml5ParserEnabled', true);
            $domOptions->set('isRemoteEnabled', false);

            $dompdf = new Dompdf($domOptions);
            $dompdf->loadHtml($html);
            $dompdf->setPaper(
                $options->get('paper_size', 'A4'),
                $options->get('orientation', 'landscape'),
            );
            $dompdf->render();

            file_put_contents($targetPath, $dompdf->output());

            return ConversionResult::success(
                outputPath: $targetPath,
                sourceFormat: $sourceFormat,
                targetFormat: $targetFormat,
                metadata: [
                    'slide_count' => $presentation->getSlideCount(),
                ],
            );
        } catch (ConversionException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ConversionException::conversionFailed($sourceFormat, $targetFormat, $e->getMessage());
        }
    }

    private function presentationToHtml(\PhpOffice\PhpPresentation\PhpPresentation $presentation): string
    {
        $slides = [];

        for ($i = 0; $i < $presentation->getSlideCount(); $i++) {
            $slide     = $presentation->getSlide($i);
            $slideHtml = $this->slideToHtml($slide, $i + 1, $presentation->getSlideCount());
            $slides[]  = $slideHtml;
        }

        $body = implode('', $slides);

        return <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { font-family: DejaVu Sans, sans-serif; }
                .slide {
                    width: 100%;
                    min-height: 400px;
                    padding: 40px;
                    border-bottom: 2px solid #ccc;
                    page-break-after: always;
                }
                .slide:last-child { border-bottom: none; page-break-after: avoid; }
                .slide-number { font-size: 9pt; color: #999; margin-bottom: 10px; }
                .slide-text { font-size: 13pt; margin-bottom: 8px; line-height: 1.5; }
                .slide-title { font-size: 20pt; font-weight: bold; margin-bottom: 16px; }
            </style>
        </head>
        <body>{$body}</body>
        </html>
        HTML;
    }

    private function slideToHtml(\PhpOffice\PhpPresentation\Slide $slide, int $index, int $total): string
    {
        $content = "<div class=\"slide\">";
        $content .= "<div class=\"slide-number\">Slide {$index} / {$total}</div>";

        foreach ($slide->getShapeCollection() as $shape) {
            if ($shape instanceof RichText) {
                $isFirst = true;
                foreach ($shape->getParagraphs() as $paragraph) {
                    $text = '';
                    foreach ($paragraph->getRichTextElements() as $element) {
                        if (method_exists($element, 'getText')) {
                            $text .= htmlspecialchars($element->getText());
                        }
                    }
                    if ($text !== '') {
                        $class    = $isFirst ? 'slide-title' : 'slide-text';
                        $content .= "<div class=\"{$class}\">{$text}</div>";
                        $isFirst  = false;
                    }
                }
            }
        }

        $content .= "</div>";
        return $content;
    }
}
