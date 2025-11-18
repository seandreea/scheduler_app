<?php
namespace AssigmentApp;

use AssigmentApp\Controller\TaskController;
use AssigmentApp\Handler\CustomErrorHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Logger;

class App
{
    /**
     * Stores an instance of the Slim application.
     *
     * @var \Slim\App
     */
    private $app;
    private $logger;

    public function __construct() 
    {
        $this->app = \DI\Bridge\Slim\Bridge::create();

        // Set Logger
        $this->setLogger();

        // Set Middleware
        $this->setMiddleware();

        // Set routes
        $this->setRoutes();
    }

    private function setLogger() 
    {
        $this->logger = new Logger('assigment-app');
        $this->logger->pushHandler(new RotatingFileHandler(__DIR__ . '/../logs/app.log')); 
    }

    private function setMiddleware() 
    {
         // Add Routing Middleware
        $this->app->addRoutingMiddleware();

        // Add Error Middleware with Logger
        $errorHandler = new CustomErrorHandler($this->app->getCallableResolver(), $this->app->getResponseFactory(), $this->logger);
        // Add Error Middleware
        $errorMiddleware = $this->app->addErrorMiddleware(true, true, true, $this->logger);
        $errorMiddleware->setDefaultErrorHandler($errorHandler);
    }

    private function setRoutes()
    {
        $this->app->post('/api/task-assignment', [TaskController::class, 'assign']);
    }

    /**
     * Get an instance of the application.
     *
     * @return \Slim\App
     */
    public function getApp()
    {
        return $this->app;
    }

    /**
     * Get the logger instance
     * @return Logger
     */
    public function getLogger()
    {
        return $this->logger;
    }
}
