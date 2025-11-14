<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use AssigmentApp\Controller\TaskController;
use AssigmentApp\Handler\CustomErrorHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Logger;

$logger = new Logger('assigment-app');
$logger->pushHandler(new RotatingFileHandler(__DIR__ . '/../logs/app.log')); 

$app = \DI\Bridge\Slim\Bridge::create();

// Add Routing Middleware
$app->addRoutingMiddleware();

// Add Error Middleware with Logger
$errorHandler = new CustomErrorHandler($app->getCallableResolver(), $app->getResponseFactory(), $logger);
// Add Error Middleware
$errorMiddleware = $app->addErrorMiddleware(true, true, true, $logger);
$errorMiddleware->setDefaultErrorHandler($errorHandler);

//------------- Routes -------------------
$app->post('/api/task-assignment', [TaskController::class, 'assign']);

$app->run();
