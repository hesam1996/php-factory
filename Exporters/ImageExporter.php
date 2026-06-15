<?php

namespace Exporters;

use Classes\LogController;
use Classes\MethodController;
use Contracts\ExporterInterface;
use Enums\ExportType;

class ImageExporter implements ExporterInterface
{
    private $logController;
    private $methodController;

    public function __construct()
    {
        $this->logController = new LogController();
        $this->methodController = new MethodController();
    }

    public function export(string $content, ExportType $slug): void
    {
        // file will be saved as image here...
        $msg = "Content has been exported as an Image";
        $ip = getUserIP();
        $this->logController->store($slug, $msg, $ip);

        $this->methodController->incrementDownload($slug);
    }
}