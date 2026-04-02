<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\ParserController;
use App\Middleware\LoggingMiddleware;
use App\Service\Logger;
use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Crear logger
$logger = new Logger();

// Crear la aplicación Slim
$app = AppFactory::create();

$app->setBasePath('/api');

// Middleware de logging
$app->add(new LoggingMiddleware($logger));

$app->addBodyParsingMiddleware();

$errorMiddleware = $app->addErrorMiddleware(true, true, true);
$errorMiddleware->setDefaultErrorHandler(function (
    Request $request,
    \Throwable $exception,
    bool $displayErrorDetails,
    bool $logErrors,
    bool $logErrorDetails
) use ($logger, $app) {
    $logger->logException($exception);
    
    $statusCode = 500;
    $message = 'Error interno del servidor';
    
    if (method_exists($exception, 'getCode') && $exception->getCode() >= 400 && $exception->getCode() < 600) {
        $statusCode = $exception->getCode();
    }
    
    if ($exception instanceof \Slim\Exception\HttpNotFoundException) {
        $statusCode = 404;
        $message = 'Recurso no encontrado';
    } elseif ($exception instanceof \Slim\Exception\HttpMethodNotAllowedException) {
        $statusCode = 405;
        $message = 'Método no permitido. Métodos válidos: ' . implode(', ', $exception->getAllowedMethods());
    }
    
    $error = [
        'success' => false,
        'error' => [
            'message' => $message,
            'code' => $statusCode
        ]
    ];
    
    if ($displayErrorDetails) {
        $error['error']['details'] = [
            'exception' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => basename($exception->getFile()),
            'line' => $exception->getLine()
        ];
    }
    
    $response = $app->getResponseFactory()->createResponse($statusCode);
    $response->getBody()->write(json_encode($error, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    
    return $response
        ->withHeader('Content-Type', 'application/json')
        ->withHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
        ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->withHeader('Access-Control-Allow-Credentials', 'true');
});

// Middleware CORS — debe añadirse DESPUÉS del error middleware para envolverlo
$app->add(function (Request $request, $handler) use ($app) {
    if ($request->getMethod() === 'OPTIONS') {
        $response = $app->getResponseFactory()->createResponse(204);
        return $response
            ->withHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
            ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->withHeader('Access-Control-Allow-Credentials', 'true')
            ->withHeader('Access-Control-Max-Age', '86400');
    }

    $response = $handler->handle($request);
    return $response
        ->withHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
        ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->withHeader('Access-Control-Allow-Credentials', 'true');
});

// Manejar preflight requests OPTIONS
$app->options('/{routes:.+}', function (Request $request, Response $response) {
    return $response;
});

// Endpoint para parsear código
$app->post('/parse', function (Request $request, Response $response) {
    $controller = new ParserController();
    return $controller->parse($request, $response);
});

// Endpoint para obtener tabla de errores en HTML
$app->get('/errors', function (Request $request, Response $response) {
    $controller = new ParserController();
    return $controller->errorsHtml($request, $response);
});

// Endpoint para obtener tabla de simbolos en HTML
$app->get('/symbols', function (Request $request, Response $response) {
    $controller = new ParserController();
    return $controller->symbolsHtml($request, $response);
});

// Ruta de prueba
$app->get('/', function (Request $request, Response $response) {
    $data = [
        'success' => true,
        'message' => 'API del Parser Golampi',
        'version' => '1.0.0',
        'endpoints' => [
            'POST /api/parse' => 'Parsear e interpretar código',
            'GET /api/errors' => 'Obtener reporte HTML de errores',
            'GET /api/symbols' => 'Obtener reporte HTML de simbolos'
        ]
    ];
    $response->getBody()->write(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();
