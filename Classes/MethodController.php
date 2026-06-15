<?php

namespace Classes;

use Config\DBConnection;
use Enums\ExportType;
use PDO;

class MethodController
{
    function getAll(): array|null
    {
        $connection = DBConnection::$connection;

        $sql = "SELECT * FROM methods ORDER BY id DESC";
        $stmt = $connection->prepare($sql);
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $logs;
    }

    function fetch(ExportType $slug)
    {
        $connection = DBConnection::$connection;

        $sql = "SELECT * FROM methods WHERE slug = :slug";
        $stmt = $connection->prepare($sql);
        $stmt->execute([
            'slug' => $slug->value
        ]);

        $log = $stmt->fetch(PDO::FETCH_ASSOC);

        return $log;
    }

    function incrementDownload(ExportType $slug): void
    {
        $connection = DBConnection::$connection;

        $sql = "UPDATE methods
        SET downloads = downloads + 1
        WHERE slug = :slug";

        $stmt = $connection->prepare($sql);
        $stmt->execute([
            'slug' => $slug->value
        ]);
    }
}