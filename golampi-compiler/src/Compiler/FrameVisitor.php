<?php

use Context\BlockStmtContext;
use Context\ForStmtContext;
use Context\IfStmtContext;
use Context\VarDclContext;
use Context\WhileStmtContext;
use Context\ShortVarDclContext;
use Context\ConstDclContext;
use Context\SwitchStmtContext;
use Context\InfiniteForStmtContext;
use Context\RangeForStmtContext;

class FrameElement
{
	public string $name;
	public int $offset;

	public function __construct(string $name, int $offset)
	{
		$this->name = $name;
		$this->offset = $offset;
	}
}

class FrameVisitor extends GolampiBaseVisitor
{
	/** @var array<FrameElement> */
	public array $frame;

	public int $localOffset;
	public int $baseOffset;

	public function __construct(int $baseOffset)
	{
		$this->frame = [];
		$this->localOffset = 0;
		$this->baseOffset = $baseOffset;
	}

	public function visitVarDcl(VarDclContext $context): null
	{
		$ids = $context->ID();
		if ($ids === null) {
			return null;
		}

		$idNodes = is_array($ids) ? $ids : [$ids];

		foreach ($idNodes as $idNode) {
			$name = $idNode->getText();
			$this->frame[] = new FrameElement($name, $this->baseOffset + $this->localOffset);
			$this->localOffset += 1;
		}

		return null;
	}

	public function visitShortVarDcl(ShortVarDclContext $context): null
	{
		$ids = $context->ID();
		if ($ids === null) {
			return null;
		}

		$idNodes = is_array($ids) ? $ids : [$ids];

		foreach ($idNodes as $idNode) {
			$name = $idNode->getText();
			$this->frame[] = new FrameElement($name, $this->baseOffset + $this->localOffset);
			$this->localOffset += 1;
		}

		return null;
	}

	public function visitConstDcl(ConstDclContext $context): null
	{
		$ids = $context->ID();
		if ($ids === null) {
			return null;
		}

		$idNodes = is_array($ids) ? $ids : [$ids];

		foreach ($idNodes as $idNode) {
			$name = $idNode->getText();
			$this->frame[] = new FrameElement($name, $this->baseOffset + $this->localOffset);
			$this->localOffset += 1;
		}

		return null;
	}

	public function visitBlockStmt(BlockStmtContext $context): null
	{
		foreach ($context->inst() as $inst) {
			$this->visit($inst);
		}

		return null;
	}

	public function visitIfStmt(IfStmtContext $context): null
	{
		$this->visit($context->stmt(0));

		$elseStmt = $context->stmt(1);
		if ($elseStmt !== null) {
			$this->visit($elseStmt);
		}

		return null;
	}

	public function visitWhileStmt(WhileStmtContext $context): null
	{
		foreach ($context->inst() as $inst) {
			$this->visit($inst);
		}

		return null;
	}

	public function visitForStmt(ForStmtContext $context): null
	{
		$forInit = $context->forInit();
		if ($forInit !== null && $forInit->decl() !== null) {
			$this->visit($forInit->decl());
		}

		foreach ($context->inst() as $inst) {
			$this->visit($inst);
		}

		return null;
	}

	public function visitRangeForStmt(RangeForStmtContext $context): null
	{
		$iterador = $context->ID()->getText();
		$this->frame[] = new FrameElement($iterador, $this->baseOffset + $this->localOffset);

		$this->localOffset += 1;

		foreach($context->inst() as $inst) {
			$this->visit($inst);
		}

		return null;
	}

	public function visitSwitchStmt(SwitchStmtContext $context): null
    {
        // Visitar las instrucciones dentro de cada 'case'
        foreach ($context->case() as $caseContext) {
            foreach ($caseContext->inst() as $inst) {
                $this->visit($inst);
            }
        }

        // Visitar las instrucciones del bloque 'default'
        foreach ($context->inst() as $inst) {
            $this->visit($inst);
        }

        return null;
    }

    public function visitInfiniteForStmt(InfiniteForStmtContext $context): null
    {
        // Visitar las instrucciones dentro del bucle infinito
        foreach ($context->inst() as $inst) {
            $this->visit($inst);
        }

        return null;
    }
}
