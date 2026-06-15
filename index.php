<?php
require_once "bootstrap.php";
require_once "check.php";

use Classes\MethodController;
use Classes\LogController;
use Enums\ExportType;
use Services\ExportService;

//Useful classes
$methodController = new MethodController();
$logController = new LogController();

//Check user clicked 'Download or Not'
$method = $_GET['save_method'] ?? null;
$method_str = ExportType::tryFrom($method);

$error = null;

if (isset($_GET['save_method']) && !$method) {
    $error = "No method selected";
}

if (isset($_GET['save_method'])) {
    $methodInfo = $methodController->fetch($method_str);
    if (!$methodInfo || !$method_str) {
        header('Location: ' . URL_ROOT . 'notfound');
    } else {
        //Call & Use Service
        $service = new ExportService();
        $service->export('test content', $method_str);
        header('Location: ' . URL_ROOT);
    }
}

//Fetch Logs
$logs = $logController->getAll();

//Fetch files
$methods = $methodController->getAll();

//Total Saves
$totalSaves = array_sum(array_column($methods, 'downloads'));
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factory Pattern Simulation in Pure PHP - Demo</title>
    <meta name="description" content="Factory Method Pattern Simulation in Pure PHP | Hesam Kazembeygi">
    <meta name="keywords"
          content="factory design pattern,factory design pattern in php, Hesam Kazembeygi">
    <link rel="stylesheet" href="Assets/css/bootstrap.css">
    <link rel="stylesheet" href="Assets/css/style.css">
</head>
<body>

<div class="container py-5">
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1">File Download Factory Method</h2>
            <small class="text-secondary">Factory Method Pattern Simulation in Pure PHP</small>
            <span class="text-secondary"> | </span>
            <small class="text-secondary">Click the Save As buttons to generate the output using the factory</small>
            <span class="text-secondary"> | </span>
            <small class="text-secondary">Note that no actual file is downloaded, This is just a test</small>
        </div>

        <span class="badge badge-soft px-3 py-2">
             <?= date('l d F Y') ?>
        </span>
    </div>

    <div class="row g-4">
        <!-- LEFT SIDE -->
        <div class="col-lg-8">
            <!-- Text -->
            <div class="glass-card p-4 mb-4">
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="mb-0">Available Text</h5>
                </div>

                <p class="text-justify">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                    pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed
                    diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl
                    malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad
                    litora torquent per conubia nostra inceptos himenaeos.
                </p>

                <p class="text-justify">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae
                    pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed
                    diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl
                    malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad
                    litora torquent per conubia nostra inceptos himenaeos.
                </p>

                <div class="d-flex justify-content-start align-items-center gap-2 mt-5">
                    <?php
                    foreach ($methods as $method) {
                        ?>
                        <a href="<?= URL_ROOT . '?save_method=' . $method['slug'] ?>" class="btn btn-download btn-sm"><?= $method['title'] ?></a>
                        <?php
                    }
                    ?>
                </div>
            </div>

            <!-- LIVE LOG -->
            <div class="glass-card p-4">
                <h5 class="mb-3">Live Activity Log</h5>

                <div class="event-log">
                    <?php
                    foreach ($logs as $log) {
                        ?>
                        <?= "[" . $log['created_at'] . '] ' . $log['msg'] ?><br>
                        <?php
                    }
                    ?>
                </div>

            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-lg-4">
            <!-- STATS -->
            <div class="glass-card p-4 mb-4">
                <h5 class="mb-3">Statistics</h5>

                <?php
                foreach ($methods as $method) {
                    ?>
                    <div class="mb-3">
                        <small class="text-secondary"><?= $method['title'] ?></small>
                        <div class="stat-value"><?= $method['downloads'] ?></div>
                    </div>
                    <?php
                }
                ?>

                <div>
                    <small class="text-secondary">Total Saves</small>
                    <div class="stat-value"><?= $totalSaves ?></div>
                </div>
            </div>

            <!-- OBSERVERS -->
            <div class="glass-card p-4">
                <h5 class="mb-3">Factory Methods (Exporters)</h5>

                <div class="observer-box">
                    <span class="observer-active">🟢 ImageExporter</span>
                    <span class="observer-active">🟢 PdfExporter</span>
                    <span class="observer-active">🟢 TxtExporter</span>
                    <span class="observer-active">🟢 WordExporter</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12 mt-5">
            <p class="m-0 text-center text-light-emphasis">
                Implemented by
                <a class="text-light-emphasis" target="_blank" href="https://kazembeygi.com">
                    Hesam Kazembeygi
                </a>
            </p>
        </div>

        <div class="col-12 mt-3">
            <ul class="footer-social m-0 p-0 d-flex justify-content-center align-items-center gap-4">
                <li>
                    <a target="_blank" href="https://github.com/hesam1996">
                        <img src="<?= URL_ROOT ?>Assets/images/github.png" alt="Hesam Kazembeygi GitHub">
                    </a>
                </li>

                <li>
                    <a target="_blank" href="https://www.linkedin.com/in/hessam-kazembeygi/">
                        <img src="<?= URL_ROOT ?>Assets/images/linkedin.png" alt="Hesam Kazembeygi Linkedin">
                    </a>
                </li>

                <li>
                    <a target="_blank" href="https://kazembeygi.com">
                        <img src="<?= URL_ROOT ?>Assets/images/website.png" alt="Hesam Kazembeygi Website">
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>