<?php

namespace App\Handler;

use App\Service\Logger;
use Psr\Http\Message\ResponseInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Handlers\ErrorHandler as SlimErrorHandler;

class CustomErrorHandler extends SlimErrorHandler
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    protected function respond(): ResponseInterface
    {
        $exception = $this->exception;
        $statusCode = 500;
        $message = 'Error interno del servidor';
        $type = 'InternalServerError';

        // Determinar el tipo de error
        if ($exception instanceof HttpNotFoundException) {
            $statusCode = 404;
            $message = 'Recurso no encontrado';
            $type = 'NotFound';
        } elseif ($exception instanceof HttpMethodNotAllowedException) {
            $statusCode = 405;
            $message = 'Método no permitido';
            $type = 'MethodNotAllowed';
        }

        // Log del error
        $this->logger->error($message, [
            'type' => $type,
            'code' => $statusCode,
            'exception' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine()
        ]);

        // Respuesta JSON limpia
        $error = [
            'success' => false,
            'error' => [
                'type' => $type,
                'message' => $message,
                'code' => $statusCode
            ]
        ];

        // En modo desarrollo, agregar detalles
        if ($this->displayErrorDetails) {
            $error['error']['details'] = [
                'exception' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine()
            ];
        }

        $response = $this->responseFactory->createResponse($statusCode);
        $response->getBody()->write(json_encode($error, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
