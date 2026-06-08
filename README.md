# FileConversion

PHP 8.3 библиотека для конвертации файлов между различными форматами.

## Поддерживаемые конвертации

| Источник | Цели |
|----------|------|
| Изображения (jpg, png, gif, webp, bmp, tiff, avif) | Любой другой формат из этого списка |
| xls, xlsx | xlsx, xls, csv, pdf, txt, md |
| csv | xlsx, xls, pdf, txt, md |
| md | doc, docx, txt, pdf |
| txt | doc, docx, md, pdf, xlsx, xls |
| ppt, pptx | pdf |

## Установка

```bash
composer require fileconversion/fileconversion
```

## Использование

### Standalone (без фреймворка)

```php
use FileConversion\ConversionManager;
use FileConversion\Support\ConversionOptions;

$manager = new ConversionManager();

// Автоопределение форматов по расширению
$result = $manager->convert('input.xlsx', 'output.pdf');

if ($result->isSuccess()) {
    echo "Конвертировано: " . $result->getOutputPath();
} else {
    echo "Ошибка: " . $result->getError();
}

// С опциями
$options = ConversionOptions::defaults()
    ->quality(85)
    ->paperSize('A4')
    ->orientation('portrait');

$result = $manager->convert('report.csv', 'report.pdf', $options);

// Явное указание форматов
$result = $manager->convertExplicit('data', 'data.xlsx', 'csv', 'xlsx');

// Проверка поддержки конвертации
if ($manager->canConvert('png', 'webp')) {
    $manager->convert('photo.png', 'photo.webp');
}
```

### Laravel

1. Установка:

```bash
composer require fileconversion/fileconversion
```

Пакет авторегистрируется через Package Discovery.

2. Публикация конфига:

```bash
php artisan vendor:publish --tag=file-conversion-config
```

3. Использование через фасад:

```php
use FileConversion\Bridges\Laravel\Facades\FileConverter;
use FileConversion\Support\ConversionOptions;

// В контроллере
public function convert(Request $request): JsonResponse
{
    $result = FileConverter::convert(
        $request->file('source')->path(),
        storage_path('app/converted/output.pdf'),
    );

    return response()->json(['path' => $result->getOutputPath()]);
}
```

4. Использование через DI:

```php
use FileConversion\ConversionManager;

public function __construct(private readonly ConversionManager $converter) {}
```

### Symfony

1. Регистрация бандла в `config/bundles.php`:

```php
return [
    // ...
    FileConversion\Bridges\Symfony\FileConversionBundle::class => ['all' => true],
];
```

2. Использование через DI:

```php
use FileConversion\ConversionManager;

class MyService
{
    public function __construct(private readonly ConversionManager $converter) {}

    public function run(): void
    {
        $result = $this->converter->convert('input.md', 'output.pdf');
    }
}
```

### Yii2

1. Регистрация компонента в `config/main.php`:

```php
'components' => [
    'fileConversion' => [
        'class' => \FileConversion\Bridges\Yii2\FileConversionComponent::class,
    ],
],
```

2. Использование:

```php
$result = Yii::$app->fileConversion->convert('source.pptx', 'output.pdf');
```

## Опции конвертации

```php
$options = ConversionOptions::defaults()
    ->quality(90)          // Качество изображения (1-100)
    ->width(1920)          // Ширина (изображения)
    ->height(1080)         // Высота (изображения)
    ->paperSize('A4')      // Размер бумаги для PDF
    ->orientation('landscape') // Ориентация PDF
    ->delimiter(',')       // Разделитель для CSV/TXT
    ->sheetIndex(0)        // Индекс листа (spreadsheet)
    ->encoding('UTF-8');   // Кодировка CSV
```

## Архитектура

```
src/
├── ConversionManager.php           — Главный фасад
├── Contracts/
│   ├── ConverterInterface.php      — Контракт конвертера
│   └── ConverterFactoryInterface.php
├── Converters/
│   ├── AbstractConverter.php       — Базовая логика (Template Method)
│   ├── Image/ImageConverter.php    — Изображения (Intervention Image)
│   ├── Spreadsheet/SpreadsheetConverter.php — XLS/CSV (PhpSpreadsheet)
│   ├── Document/
│   │   ├── MarkdownConverter.php   — MD → doc/docx/txt/pdf
│   │   └── TxtConverter.php       — TXT → doc/docx/md/pdf/xls/xlsx
│   └── Presentation/
│       └── PresentationToPdfConverter.php — PPT/PPTX → PDF
├── Support/
│   ├── ConversionResult.php        — Value Object результата
│   ├── ConversionOptions.php       — Immutable Value Object опций
│   ├── ConverterRegistry.php       — Реестр конвертеров (Registry Pattern)
│   └── FileFormat.php              — Enum форматов
└── Exceptions/
    └── ConversionException.php
bridges/
├── Laravel/                        — ServiceProvider + Facade
├── Symfony/                        — Bundle + Extension
└── Yii2/                           — Component
```

## Зависимости

| Библиотека | Назначение |
|-----------|-----------|
| `intervention/image` | Конвертация изображений (GD/Imagick) |
| `phpoffice/phpspreadsheet` | XLS, XLSX, CSV |
| `phpoffice/phpword` | DOC, DOCX |
| `phpoffice/phppresentation` | PPT, PPTX |
| `dompdf/dompdf` | Генерация PDF |
| `league/commonmark` | Парсинг Markdown |

## Требования

- PHP 8.3+
- Расширение `gd` или `imagick` (для конвертации изображений)
