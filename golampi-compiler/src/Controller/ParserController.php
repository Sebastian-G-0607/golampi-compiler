<?php

namespace App\Controller;

use InterpreterService;
use App\Service\Logger;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Exception;


class ParserController
{
    private const ERRORS_HTML_PATH = __DIR__ . '/../../outputs/errors.html';
    private const SYMBOLS_HTML_PATH = __DIR__ . '/../../outputs/symbols.html';

    private Logger $logger;

    public function __construct()
    {
        $this->logger = new Logger();
    }

    /**
     * Endpoint para parsear e interpretar código
     * Recibe JSON con el campo 'code' que contiene el código a interpretar
     */
    public function parse(Request $request, Response $response): Response
    {
        try {
            // Obtener los datos del cuerpo de la petición
            $data = $request->getParsedBody();

            // Validar que data es un array
            if (!is_array($data)) {
                $this->logger->warning('Invalid request body - not JSON');
                return $this->errorResponse($response, 'El cuerpo de la petición debe ser JSON válido', 400);
            }

            // Validar que se envió el código
            if (!isset($data['code'])) {
                $this->logger->warning('Missing "code" field in request');
                return $this->errorResponse($response, 'El campo "code" es requerido', 400);
            }

            if (!is_string($data['code'])) {
                $this->logger->warning('Invalid "code" field type');
                return $this->errorResponse($response, 'El campo "code" debe ser una cadena de texto', 400);
            }

            if (empty(trim($data['code']))) {
                $this->logger->warning('Empty code provided');
                return $this->errorResponse($response, 'El campo "code" no puede estar vacío', 400);
            }

            $code = $data['code'];

            $this->logger->info('Parsing code (' . strlen($code) . ' chars)');

            // Crear el servicio e interpretar el código
            $interpreterService = new InterpreterService();
            $result = $interpreterService->interpret($code);

            $this->logger->info('Interpretation successful');

            // Responder con éxito
            $responseData = [
                'success' => true,
                'message' => 'Código interpretado exitosamente',
                'data' => $result
            ];

            $response->getBody()->write(json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(200);

        } catch (Exception $e) {
            // Log de la excepción
            $this->logger->logException($e);

            // Manejar errores
            $errorData = [
                'success' => false,
                'error' => [
                    'type' => 'InterpretationError',
                    'message' => 'Error al interpretar el código: ' . $e->getMessage(),
                    'details' => [
                        'line' => $e->getLine(),
                        'file' => basename($e->getFile())
                    ]
                ]
            ];

            $response->getBody()->write(json_encode($errorData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    public function errorsHtml(Request $request, Response $response): Response
    {
        try {
            if (!file_exists(self::ERRORS_HTML_PATH)) {
                $interpreterService = new InterpreterService();
                $interpreterService->writeEmptyErrorsReport();
            }

            $html = file_get_contents(self::ERRORS_HTML_PATH);
            if ($html === false) {
                return $this->errorResponse($response, 'No se pudo leer el archivo de errores', 500);
            }

            $response->getBody()->write($html);
            return $response
                ->withHeader('Content-Type', 'text/html; charset=UTF-8')
                ->withStatus(200);
        } catch (Exception $e) {
            $this->logger->logException($e);
            return $this->errorResponse($response, 'Error al obtener el reporte de errores', 500);
        }
    }

    public function symbolsHtml(Request $request, Response $response): Response
    {
        try {
            if (!file_exists(self::SYMBOLS_HTML_PATH)) {
                $interpreterService = new InterpreterService();
                $interpreterService->writeEmptySymbolsReport();
            }

            $html = file_get_contents(self::SYMBOLS_HTML_PATH);
            if ($html === false) {
                return $this->errorResponse($response, 'No se pudo leer el archivo de simbolos', 500);
            }

            $response->getBody()->write($html);
            return $response
                ->withHeader('Content-Type', 'text/html; charset=UTF-8')
                ->withStatus(200);
        } catch (Exception $e) {
            $this->logger->logException($e);
            return $this->errorResponse($response, 'Error al obtener el reporte de simbolos', 500);
        }
    }

    private function errorResponse(Response $response, string $message, int $statusCode): Response
    {
        $errorData = [
            'success' => false,
            'error' => [
                'type' => 'ValidationError',
                'message' => $message,
                'code' => $statusCode
            ]
        ];

        $response->getBody()->write(json_encode($errorData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($statusCode);
    }
}
