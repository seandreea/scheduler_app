<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

// Run app
$app = (new AssigmentApp\App())->getApp();
$app->run();
