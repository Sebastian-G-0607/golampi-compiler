<?php

namespace App\Middleware;

use App\Service\Logger;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class LoggingMiddleware
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Log de la petición entrante
        $this->logger->info(sprintf(
            '%s %s',
            $request->getMethod(),
            (string) $request->getUri()->getPath()
        ));

        $startTime = microtime(true);

        try {
            // Procesar la petición
            $response = $handler->handle($request);
            
            $duration = round((microtime(true) - $startTime) * 1000, 2);
            
            // Log de la respuesta
            $this->logger->info(sprintf(
                'Response: %d (%s ms)',
                $response->getStatusCode(),
                $duration
            ));

            return $response;
            
        } catch (\Throwable $e) {
            $this->logger->logException($e);
            throw $e;
        }
    }
}
