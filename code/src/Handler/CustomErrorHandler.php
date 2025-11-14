<?php 

declare(strict_types=1);

namespace AssigmentApp\Handler;

use AssigmentApp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Handlers\ErrorHandler as SlimErrorHandler;

class CustomErrorHandler extends SlimErrorHandler
{
    /**
     * @inheritdoc
     */
    protected function respond(): Response
    {
        $statusCode = 500;
        $message = "An internal error has occurred.";
        $code = "100";

        if ($this->exception instanceof RequestException) {
            $message = $this->exception->getMessage();
            $code = "101";
            $statusCode = 400;
        }

        $payload = [
            'code' => $code,
            'error' => $message
        ];

        $response = $this->responseFactory->createResponse($statusCode);
        $response->getBody()->write(json_encode($payload, JSON_PRETTY_PRINT));

        return $response->withHeader('Content-Type', 'application/json');
    }
}