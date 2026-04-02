<?php

class BreakException extends Exception
{
	public int $line;
	public int $column;

	public function __construct(string $message = "Unexpected break statement", int $line = 0, int $column = 0)
	{
		$this->line   = $line;
		$this->column = $column;
		parent::__construct($message);
	}
}

class ContinueException extends Exception
{
	public int $line;
	public int $column;

	public function __construct(string $message = "Unexpected continue statement", int $line = 0, int $column = 0)
	{
		$this->line   = $line;
		$this->column = $column;
		parent::__construct($message);
	}
}

class ReturnException extends Exception
{
	public array $values;
	public int $line;
	public int $column;

	public function __construct(array $values, int $line = 0, int $column = 0)
	{
		$this->values = $values;
		$this->line   = $line;
		$this->column = $column;
		parent::__construct("Unexpected return statement");
	}
	// public array $values;

	// public function __construct(array $values)
	// {
	// 	parent::__construct("Return statement");
	// 	$this->values = $values;
	// }
}
