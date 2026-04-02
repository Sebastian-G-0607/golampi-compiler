<?php

use Context\FuncDclContext;
use Context\RefParamContext;
use Context\ValueParamContext;
use Context\ArgListContext;
use Context\RefArgContext;
use Context\ValArgContext;

class ForeignFunction implements Invocable
{
	use TypeHelpers;
	private Environment $closure;
	private FuncDclContext $node;

	public function __construct(FuncDclContext $node, Environment $closure)
	{
		$this->node = $node;
		$this->closure = $closure;
	}

	public function getNode(): FuncDclContext
	{
		return $this->node;
	}

	public function arity(): int
	{
		$paramList = $this->node->paramList();

		if ($paramList === null) {
			return 0;
		}

		return count($paramList->param());
	}

	public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
	{
		$newEnv = new Environment($this->closure, Environment::nextScopeName($this->node->ID()->getText()));
		$beforeCallEnv = $visitor->currentEnvironment;
		$visitor->currentEnvironment = $newEnv;

		$paramList = $this->node->paramList();
		if ($paramList !== null) {
			$params = $paramList->param();

			for ($i = 0; $i < count($params); $i++) {
				$param = $params[$i];

				if ($param instanceof ValueParamContext) {
					$type = $param->type()->getText();
					$expectedType = $this->getType($type);

					if ($expectedType !== null && $expectedType !== "Unknown type")
					{
						if ($expectedType === "ArrayValue") {
							if (!($args[$i] instanceof ArrayValue)) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
							if ($args[$i]->type !== $type) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
						}
	
						if ($args[$i]::class !== $expectedType) {
							$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
								$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
							);
							return new VoidValue();
						}

						$paramName = $param->ID()->getText();
						$paramToken = $param->ID()->getSymbol();
						$visitor->currentEnvironment->declareVariable($paramName, clone $args[$i], $paramToken);
					}
					else {
						$visitor->output .= $visitor->errorRepo->addSemantic("Unknown type for parameter " . ($i + 1) . ": $type",
							$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
						);
						return new VoidValue();
					}
				}

				else if ($param instanceof RefParamContext) {
					// enforce that the caller must pass & for reference parameters
					if ($context === null || !($context->arg($i) instanceof RefArgContext)) {
						$argToken = ($context !== null)
							? $context->arg($i)->expr()->start
							: null;
						$visitor->output .= $visitor->errorRepo->addSemantic(
							"Parameter " . ($i + 1) . " must be passed by reference using '&'",
							$argToken ? $argToken->getLine() : 0,
							$argToken ? $argToken->getCharPositionInLine() + 1 : 0
						);
						return new VoidValue();
					}

					$type = $param->type()->getText();
					$expectedType = $this->getType($type);

					if ($expectedType !== null && $expectedType !== "Unknown type"){
						if ($expectedType === "ArrayValue") {
							if (!($args[$i] instanceof ArrayValue)) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
							if ($args[$i]->type !== $type) {
								$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
									$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
								);
								return new VoidValue();
							}
						}
	
						if ($args[$i]::class !== $expectedType) {
							$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch for parameter " . ($i + 1) . ": expected $type",
								$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
							);
							return new VoidValue();
						}
	
						$paramName = $param->ID()->getText();
						$paramToken = $param->ID()->getSymbol();
						$visitor->currentEnvironment->declareVariable($paramName, $args[$i], $paramToken);
					}
					else {
						$visitor->output .= $visitor->errorRepo->addSemantic("Unknown type for parameter " . ($i + 1) . ": $type",
							$context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
						);
						return new VoidValue();
					}
				}
				
				else {
					$visitor->output .= $visitor->errorRepo->addSemantic("Invalid parameter type",
						$param->start->getLine(), $param->start->getCharPositionInLine() + 1
					);
					return new NilValue();
				}	
			}
		}

		try {
			foreach ($this->node->inst() as $inst) {
				$visitor->visit($inst);
			}
		} catch (ReturnException $e) {
			if (($e->values !== null) && (count($e->values) > 0)) {
				// comprobación de tipos
				foreach($e->values as $index => $value) {
					try{
						$tipo = $this->resolveType($value::class);
						if ($tipo === "array") {
							$tipo = $value->type;
						}
					}
					catch (\InvalidArgumentException $ex) {
						throw $ex;
					}
					if ($tipo !== null && $this->node->returnTypeList() !== null) {
						$returnTypeNode = $this->node->returnTypeList()->type($index);
						$returnType = $returnTypeNode->getText();
						if ($returnType !== null && $returnType !== $tipo) {
							$visitor->output .= $visitor->errorRepo->addSemantic("Type mismatch in return value: expected " . $returnType,
								$returnTypeNode->start->getLine(), $returnTypeNode->start->getCharPositionInLine() + 1
							);
							return new NilValue();
						}
					}
				}
				return new MultipleReturnValue($e->values);
			}
			return new NilValue();
		} finally {
			$visitor->currentEnvironment = $beforeCallEnv;
		}

		return new VoidValue();
	}
}
