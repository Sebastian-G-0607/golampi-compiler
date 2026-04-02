<?php

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\InputStream;

class InterpreterService
{
    private const ERRORS_HTML_PATH = __DIR__ . '/../../outputs/errors.html';
    private const SYMBOLS_HTML_PATH = __DIR__ . '/../../outputs/symbols.html';

    public function interpret(string $code): array
    {
        // Flujo fijo provisional:
        // 1) intérprete con normalización de paquetes
        // 2) compilador ARM64 sin normalización
        $interpreterResult = $this->runPipeline($code, true, false);
        if (!empty($interpreterResult['errors'])) {
            return $interpreterResult;
        }

        return $this->runPipeline($code, false, true);
    }

    private function runPipeline(string $code, bool $normalizeCalls, bool $emitArm64): array
    {
        $consoleOutput = "";
        $errorRepo = new ErrorsTable();
        SymbolTable::clear();
        Environment::resetScopeCounters();

        try {
            if ($normalizeCalls) {
                // Normalizar paquetes estilo Go (fmt.Println → fmtPrintln, etc.)
                $code = $this->normalizePackageCalls($code);
            }

            // Análisis Léxico
            $input = InputStream::fromString($code);
            $lexer = new GolampiLexer($input);
            
            $lexer->removeErrorListeners();
            $lexer->addErrorListener(new LexicalErrorListener($errorRepo));
            $tokens = new CommonTokenStream($lexer);

            // --- 2. Análisis Sintáctico ---
            $parser = new GolampiParser($tokens);
            $parser->removeErrorListeners();
            $parser->addErrorListener(new SyntaxErrorListener($errorRepo));

            // Generar el AST. ANTLR se recuperará de errores sintácticos automáticamente.
            $tree = $parser->start();

            // Si el árbol tiene muchos errores de sintaxis, no tiene
            // sentido hacer análisis semántico.
            if ($errorRepo->hasErrors()) {
                $this->writeErrorsReport($errorRepo);
                $this->writeSymbolsReport();
                return [
                    'output' => $errorRepo->formatAllErrors(),
                    'errors' => $errorRepo->toArray(),
                    'environment' => []
                ];
            }

            // Primera Pasada de declaraciones
            $declarationsVisitor = new DeclarationVisitor($errorRepo);
            $declarationsVisitor->visit($tree);

            // Si hay errores de tipos, variables duplicadas, etc., abortamos la ejecución
            if ($errorRepo->hasErrors()) {
                $this->writeErrorsReport($errorRepo);
                $this->writeSymbolsReport();
                return [
                    'output' => $declarationsVisitor->output,
                    'errors' => $errorRepo->toArray(),
                    'environment' => $declarationsVisitor->currentEnvironment->variables
                ];
            }

            // Extraer el estado recolectado
            $globalEnv = $declarationsVisitor->currentEnvironment;
            $functionsMap = $declarationsVisitor->functions;
            $output = $declarationsVisitor->output;

            // --- 4. Análisis Semántico ---
            $visitor = new InterpreterVisitor($globalEnv, $functionsMap, $errorRepo, $output);
            $visitor->executeMain();

            if ($errorRepo->hasErrors()) {
                $this->writeErrorsReport($errorRepo);
                $this->writeSymbolsReport();
                return [
                    'output' => $visitor->output,
                    'errors' => $errorRepo->toArray(),
                    'environment' => $declarationsVisitor->currentEnvironment->variables
                ];
            }

            if (!$emitArm64) {
                return [
                    'output' => $visitor->output,
                    'errors' => $errorRepo->toArray(),
                    'environment' => $declarationsVisitor->currentEnvironment->variables
                ];
            }

            // 5. Pasada de compilador
            $compilerVisitor = new Arm64CodeGenVisitor($functionsMap, $errorRepo, $visitor->output);
            $compilerVisitor->executeMain();
            return [
                'output' => $compilerVisitor->g->__toString(),
                'errors' => $errorRepo->toArray(),
                'environment' => $declarationsVisitor->currentEnvironment->variables
            ];
        }
        catch (ReturnException $e) {
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Semantic, "Unexpected return statement", 0, 0));
        }
        catch (BreakException $e){
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Semantic, "Unexpected break statement", 0, 0));
        }
        catch (ContinueException $e){
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Semantic, "Unexpected continue statement", 0, 0));
        }
        catch (\Exception $e) {
            $consoleOutput = (isset($visitor) ? $visitor->output : '') . $errorRepo->add(new InterpreterError(ErrorType::Fatal, $e->getMessage(), 0, 0));
        }

        $this->writeErrorsReport($errorRepo);
        $this->writeSymbolsReport();

        return [
            'output'      => $consoleOutput,
            'errors'      => $errorRepo->toArray(),
            'environment' => isset($globalEnv) ? $globalEnv->variables : [],
        ];
    }

    public function writeEmptyErrorsReport(): void
    {
        $emptyErrors = new ErrorsTable();
        $this->writeErrorsReport($emptyErrors);
    }

    public function writeEmptySymbolsReport(): void
    {
        SymbolTable::clear();
        $this->writeSymbolsReport();
    }

    private function writeErrorsReport(ErrorsTable $errorRepo): void
    {
        $errorRepo->writeHtmlReport(self::ERRORS_HTML_PATH, 'Golampi Errors Table');
    }

    private function writeSymbolsReport(): void
    {
        SymbolTable::writeHtmlReport(self::SYMBOLS_HTML_PATH, 'Golampi Symbols Table');
    }

    private function normalizePackageCalls(string $code): string
    {
        // Paquetes soportados y sus funciones registradas
        $packages = ['fmt'];

        $result  = '';
        $len     = strlen($code);
        $i       = 0;

        while ($i < $len) {
            // Saltar cadenas de doble comilla sin modificarlas
            if ($code[$i] === '"') {
                $result .= $code[$i++];
                while ($i < $len) {
                    if ($code[$i] === '\\' && $i + 1 < $len) {
                        $result .= $code[$i] . $code[$i + 1];
                        $i += 2;
                        continue;
                    }
                    $result .= $code[$i];
                    if ($code[$i++] === '"') break;
                }
                continue;
            }

            // Saltar comentarios de línea
            if ($i + 1 < $len && $code[$i] === '/' && $code[$i + 1] === '/') {
                while ($i < $len && $code[$i] !== "\n") {
                    $result .= $code[$i++];
                }
                continue;
            }

            // Saltar comentarios de bloque
            if ($i + 1 < $len && $code[$i] === '/' && $code[$i + 1] === '*') {
                $result .= $code[$i] . $code[$i + 1];
                $i += 2;
                while ($i + 1 < $len && !($code[$i] === '*' && $code[$i + 1] === '/')) {
                    $result .= $code[$i++];
                }
                if ($i + 1 < $len) {
                    $result .= $code[$i] . $code[$i + 1];
                    $i += 2;
                }
                continue;
            }

            // Intentar matchear pkg.Func
            $matched = false;
            foreach ($packages as $pkg) {
                $plen = strlen($pkg);
                if (substr($code, $i, $plen + 1) === $pkg . '.') {
                    // Verificar que hay un identificador después del punto
                    $j = $i + $plen + 1;
                    if ($j < $len && ctype_alpha($code[$j])) {
                        $funcName = '';
                        while ($j < $len && (ctype_alnum($code[$j]) || $code[$j] === '_')) {
                            $funcName .= $code[$j++];
                        }
                        // Reemplazar fmt.Println → fmtPrintln
                        $result  .= $pkg . $funcName;
                        $i        = $j;
                        $matched  = true;
                        break;
                    }
                }
            }

            if (!$matched) {
                $result .= $code[$i++];
            }
        }

        return $result;
    }
}
