<?php

namespace Contracts;

use Enums\ExportType;

interface ExporterInterface
{
    public function export(string $content, ExportType $slug): void;
}