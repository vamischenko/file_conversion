<?php

declare(strict_types=1);

namespace FileConversion\Bridges\Laravel;

use FileConversion\ConversionManager;
use Illuminate\Support\ServiceProvider;

final class FileConversionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/file_conversion.php',
            'file_conversion',
        );

        $this->app->singleton(ConversionManager::class, function () {
            return new ConversionManager();
        });

        $this->app->alias(ConversionManager::class, 'file_conversion');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/file_conversion.php' => config_path('file_conversion.php'),
        ], 'file-conversion-config');
    }
}
