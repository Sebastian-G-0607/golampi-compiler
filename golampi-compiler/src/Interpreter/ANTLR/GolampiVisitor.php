<?php

/*
 * Generated from Golampi.g4 by ANTLR 4.13.2
 */

use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;

/**
 * This interface defines a complete generic visitor for a parse tree produced by {@see GolampiParser}.
 */
interface GolampiVisitor extends ParseTreeVisitor
{
	/**
	 * Visit a parse tree produced by {@see GolampiParser::start()}.
	 *
	 * @param Context\StartContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStart(Context\StartContext $context);

	/**
	 * Visit a parse tree produced by the `VarDcl` labeled alternative
	 * in {@see GolampiParser::decl()}.
	 *
	 * @param Context\VarDclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitVarDcl(Context\VarDclContext $context);

	/**
	 * Visit a parse tree produced by the `ConstDcl` labeled alternative
	 * in {@see GolampiParser::decl()}.
	 *
	 * @param Context\ConstDclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConstDcl(Context\ConstDclContext $context);

	/**
	 * Visit a parse tree produced by the `FuncDcl` labeled alternative
	 * in {@see GolampiParser::decl()}.
	 *
	 * @param Context\FuncDclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFuncDcl(Context\FuncDclContext $context);

	/**
	 * Visit a parse tree produced by the `ShortVarDcl` labeled alternative
	 * in {@see GolampiParser::decl()}.
	 *
	 * @param Context\ShortVarDclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitShortVarDcl(Context\ShortVarDclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::inst()}.
	 *
	 * @param Context\InstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitInst(Context\InstContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::paramList()}.
	 *
	 * @param Context\ParamListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParamList(Context\ParamListContext $context);

	/**
	 * Visit a parse tree produced by the `ValueParam` labeled alternative
	 * in {@see GolampiParser::param()}.
	 *
	 * @param Context\ValueParamContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitValueParam(Context\ValueParamContext $context);

	/**
	 * Visit a parse tree produced by the `RefParam` labeled alternative
	 * in {@see GolampiParser::param()}.
	 *
	 * @param Context\RefParamContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRefParam(Context\RefParamContext $context);

	/**
	 * Visit a parse tree produced by the `SingleReturn` labeled alternative
	 * in {@see GolampiParser::returnTypeList()}.
	 *
	 * @param Context\SingleReturnContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSingleReturn(Context\SingleReturnContext $context);

	/**
	 * Visit a parse tree produced by the `MultipleReturn` labeled alternative
	 * in {@see GolampiParser::returnTypeList()}.
	 *
	 * @param Context\MultipleReturnContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMultipleReturn(Context\MultipleReturnContext $context);

	/**
	 * Visit a parse tree produced by the `PrintlnStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\PrintlnStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrintlnStmt(Context\PrintlnStmtContext $context);

	/**
	 * Visit a parse tree produced by the `ExprStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\ExprStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprStmt(Context\ExprStmtContext $context);

	/**
	 * Visit a parse tree produced by the `BlockStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\BlockStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBlockStmt(Context\BlockStmtContext $context);

	/**
	 * Visit a parse tree produced by the `IfStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\IfStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfStmt(Context\IfStmtContext $context);

	/**
	 * Visit a parse tree produced by the `SwitchStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\SwitchStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchStmt(Context\SwitchStmtContext $context);

	/**
	 * Visit a parse tree produced by the `ForStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\ForStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForStmt(Context\ForStmtContext $context);

	/**
	 * Visit a parse tree produced by the `WhileStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\WhileStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitWhileStmt(Context\WhileStmtContext $context);

	/**
	 * Visit a parse tree produced by the `InfiniteForStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\InfiniteForStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitInfiniteForStmt(Context\InfiniteForStmtContext $context);

	/**
	 * Visit a parse tree produced by the `RangeForStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\RangeForStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRangeForStmt(Context\RangeForStmtContext $context);

	/**
	 * Visit a parse tree produced by the `ContinueStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\ContinueStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitContinueStmt(Context\ContinueStmtContext $context);

	/**
	 * Visit a parse tree produced by the `BreakStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\BreakStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBreakStmt(Context\BreakStmtContext $context);

	/**
	 * Visit a parse tree produced by the `ReturnStmt` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\ReturnStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnStmt(Context\ReturnStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forInit()}.
	 *
	 * @param Context\ForInitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInit(Context\ForInitContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::case()}.
	 *
	 * @param Context\CaseContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCase(Context\CaseContext $context);

	/**
	 * Visit a parse tree produced by the `Callee` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\CalleeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCallee(Context\CalleeContext $context);

	/**
	 * Visit a parse tree produced by the `Or` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\OrContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitOr(Context\OrContext $context);

	/**
	 * Visit a parse tree produced by the `PostDec` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\PostDecContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPostDec(Context\PostDecContext $context);

	/**
	 * Visit a parse tree produced by the `AddSub` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\AddSubContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAddSub(Context\AddSubContext $context);

	/**
	 * Visit a parse tree produced by the `Parens` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\ParensContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParens(Context\ParensContext $context);

	/**
	 * Visit a parse tree produced by the `Relational` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\RelationalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRelational(Context\RelationalContext $context);

	/**
	 * Visit a parse tree produced by the `String` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\StringContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitString(Context\StringContext $context);

	/**
	 * Visit a parse tree produced by the `Int` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\IntContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitInt(Context\IntContext $context);

	/**
	 * Visit a parse tree produced by the `Nil` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\NilContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNil(Context\NilContext $context);

	/**
	 * Visit a parse tree produced by the `Float` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\FloatContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFloat(Context\FloatContext $context);

	/**
	 * Visit a parse tree produced by the `Not` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\NotContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNot(Context\NotContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\ArrayExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayExpr(Context\ArrayExprContext $context);

	/**
	 * Visit a parse tree produced by the `MulDivMod` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\MulDivModContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMulDivMod(Context\MulDivModContext $context);

	/**
	 * Visit a parse tree produced by the `Bool` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\BoolContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBool(Context\BoolContext $context);

	/**
	 * Visit a parse tree produced by the `And` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\AndContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAnd(Context\AndContext $context);

	/**
	 * Visit a parse tree produced by the `PostInc` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\PostIncContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPostInc(Context\PostIncContext $context);

	/**
	 * Visit a parse tree produced by the `Assign` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\AssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssign(Context\AssignContext $context);

	/**
	 * Visit a parse tree produced by the `Negate` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\NegateContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNegate(Context\NegateContext $context);

	/**
	 * Visit a parse tree produced by the `Id` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\IdContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitId(Context\IdContext $context);

	/**
	 * Visit a parse tree produced by the `Equality` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\EqualityContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitEquality(Context\EqualityContext $context);

	/**
	 * Visit a parse tree produced by the `Rune` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\RuneContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRune(Context\RuneContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayLiteralExpr` labeled alternative
	 * in {@see GolampiParser::arrayExp()}.
	 *
	 * @param Context\ArrayLiteralExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLiteralExpr(Context\ArrayLiteralExprContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayLiteral` labeled alternative
	 * in {@see GolampiParser::array()}.
	 *
	 * @param Context\ArrayLiteralContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLiteral(Context\ArrayLiteralContext $context);

	/**
	 * Visit a parse tree produced by the `FuncCall` labeled alternative
	 * in {@see GolampiParser::call()}.
	 *
	 * @param Context\FuncCallContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFuncCall(Context\FuncCallContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayAccess` labeled alternative
	 * in {@see GolampiParser::call()}.
	 *
	 * @param Context\ArrayAccessContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayAccess(Context\ArrayAccessContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::argList()}.
	 *
	 * @param Context\ArgListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArgList(Context\ArgListContext $context);

	/**
	 * Visit a parse tree produced by the `RefArg` labeled alternative
	 * in {@see GolampiParser::arg()}.
	 *
	 * @param Context\RefArgContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRefArg(Context\RefArgContext $context);

	/**
	 * Visit a parse tree produced by the `ValArg` labeled alternative
	 * in {@see GolampiParser::arg()}.
	 *
	 * @param Context\ValArgContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitValArg(Context\ValArgContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::expList()}.
	 *
	 * @param Context\ExpListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExpList(Context\ExpListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayList()}.
	 *
	 * @param Context\ArrayListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayList(Context\ArrayListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::asgnOp()}.
	 *
	 * @param Context\AsgnOpContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAsgnOp(Context\AsgnOpContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::primitive()}.
	 *
	 * @param Context\PrimitiveContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrimitive(Context\PrimitiveContext $context);

	/**
	 * Visit a parse tree produced by the `PrimitiveType` labeled alternative
	 * in {@see GolampiParser::type()}.
	 *
	 * @param Context\PrimitiveTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrimitiveType(Context\PrimitiveTypeContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayTypeAlt` labeled alternative
	 * in {@see GolampiParser::type()}.
	 *
	 * @param Context\ArrayTypeAltContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayTypeAlt(Context\ArrayTypeAltContext $context);
}