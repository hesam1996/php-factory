<?php

namespace Services;

use Enums\ExportType;
use Factories\ExportFactory;

class ExportService
{
    public function export(
        string     $content,
        ExportType $type
    ): void
    {
        $exporter = ExportFactory::make($type);
        $exporter->export($content, $type);
    }
}