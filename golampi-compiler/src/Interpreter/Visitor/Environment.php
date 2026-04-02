<?php

use Antlr\Antlr4\Runtime\Token;

class Environment
{
    public array $variables = [];
    private ?Environment $parent;
    private string $scopeName;
    private static array $scopeCounters = [];

    public function __construct(?Environment $parent = null, string $scopeName = 'global')
    {
        $this->parent = $parent;
        $this->scopeName = $scopeName;
    }

    public function getScopeName(): string
    {
        return $this->scopeName;
    }

    public function setScopeName(string $scopeName): void
    {
        $this->scopeName = $scopeName;
    }

    public static function nextScopeName(string $prefix): string
    {
        if (!isset(self::$scopeCounters[$prefix])) {
            self::$scopeCounters[$prefix] = 0;
        }

        self::$scopeCounters[$prefix]++;
        return $prefix . '_' . self::$scopeCounters[$prefix];
    }

    public static function resetScopeCounters(): void
    {
        self::$scopeCounters = [];
    }

    public function getVariable(string $id, Token $token): ValueWrapper
    {
        if (array_key_exists($id, $this->variables)) {
            return $this->variables[$id];
        }

        if ($this->parent !== null) {
            return $this->parent->getVariable($id, $token);
        }

        throw new SemanticError("Reference error: '$id' is not defined", $token);
    }

    public function declareVariable(string $id, ValueWrapper $value, ?Token $token = null): void
    {
        if (array_key_exists($id, $this->variables)) {
            if ($token !== null) {
                throw new SemanticError("Identifier '$id' has already been declared", $token);
            }
        } else {
            $this->variables[$id] = $value;
            SymbolTable::addFromDeclaration($id, $value, $this->scopeName, $token);
        }
    }

    public function assignVariable(string $id, ValueWrapper $value, Token $token): ValueWrapper
    {
        if (array_key_exists($id, $this->variables)) {
            $this->variables[$id]->value = $value->value;
            return $value;
        }

        if ($this->parent !== null) {
            return $this->parent->assignVariable($id, $value, $token);
        }

        throw new SemanticError("Reference error: '$id' is not defined", $token);
    }
}