<?php

namespace Factories;

use Contracts\ExporterInterface;
use Enums\ExportType;
use Exporters\ImageExporter;
use Exporters\PdfExporter;
use Exporters\TxtExporter;
use Exporters\WordExporter;
use InvalidArgumentException;

class ExportFactory
{
    public static function make(
        ExportType $type
    ): ExporterInterface
    {
        return match ($type) {
            ExportType::TXT => new TxtExporter(),
            ExportType::PDF => new PdfExporter(),
            ExportType::WORD => new WordExporter(),
            ExportType::IMAGE => new ImageExporter(),
            default => throw new InvalidArgumentException(
                'Unsupported export type.'
            ),
        };
    }
}