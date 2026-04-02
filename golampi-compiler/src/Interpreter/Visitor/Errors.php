<?php

use Antlr\Antlr4\Runtime\Error\Listeners\BaseErrorListener;
use Antlr\Antlr4\Runtime\Recognizer;
use Antlr\Antlr4\Runtime\Token;
use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
use Antlr\Antlr4\Runtime\Error\Exceptions\ParseCancellationException;
use ErrorsTable;

class SemanticError extends Exception
{
    public function __construct(string $message, public Token $token)
    {
        $column = $token->getCharPositionInLine() + 1;
        $fullMessage = sprintf("%s in line %d, column %d", $message, $token->getLine(), $column);
        
        parent::__construct($fullMessage);
    }
}

class RuntimeError extends Exception
{
    public function __construct(string $message, public Token $token)
    {
        $column = $token->getCharPositionInLine() + 1;
        $fullMessage = sprintf("[Runtime Error] %s in line %d, column %d", $message, $token->getLine(), $column);
        
        parent::__construct($fullMessage);
    }
}
class LexicalErrorListener extends BaseErrorListener
{
    public function __construct(private ErrorsTable $errorRepo) {}

    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e
    ): void {
        $columna = $charPositionInLine + 1;
        $mensajeCompleto = "Lexical error: " . $msg;

        // Idealmente, su ErrorRepository debería tener un método así:
        $this->errorRepo->addLexical($mensajeCompleto, $line, $columna);
    }
}

class SyntaxErrorListener extends BaseErrorListener
{
    public function __construct(private ErrorsTable $errorRepo) {}

    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e
    ): void {
        $token = $offendingSymbol;
        $columna = $charPositionInLine + 1;
        
        // Clean up common technical names
        $msg = str_replace('<EOF>', 'end of file', $msg);
        $msg = str_replace('ID', 'identifier', $msg);

        // Format errors using regular expressions
        if (preg_match("/extraneous input '(.*?)' expecting \{(.*?)\}/", $msg, $matches) || preg_match("/extraneous input '(.*?)' expecting (.*)/", $msg, $matches)) {
            $msgFormat = "Unexpected input '%s'. Expected: %s";
            $msg = sprintf($msgFormat, $matches[1], $matches[2]);
        } elseif (preg_match("/mismatched input '(.*?)' expecting \{(.*?)\}/", $msg, $matches) || preg_match("/mismatched input '(.*?)' expecting (.*)/", $msg, $matches)) {
            $msgFormat = "Mismatched input '%s'. Expected: %s";
            $msg = sprintf($msgFormat, $matches[1], $matches[2]);
        } elseif (preg_match("/missing '(.*?)' at '(.*?)'/", $msg, $matches) || preg_match("/missing (.*?) at '(.*?)'/", $msg, $matches)) {
            $msgFormat = "Missing '%s' near '%s'";
            $msg = sprintf($msgFormat, $matches[1], $matches[2]);
        } elseif (preg_match("/no viable alternative at input '(.*?)'/", $msg, $matches)) {
            $msgFormat = "Unrecognized input near '%s'";
            $msg = sprintf($msgFormat, $matches[1]);
        }
        
        $this->errorRepo->addSyntactic($msg, $line, $columna);
    }
}