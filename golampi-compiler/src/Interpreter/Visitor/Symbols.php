<?php

use Antlr\Antlr4\Runtime\Token;

class SymbolEntry
{
	public function __construct(
		public readonly string $identifier,
		public readonly string $type,
		public readonly string $scope,
		public readonly string $value,
		public readonly int $line,
		public readonly int $column,
	) {}

	public function toArray(): array
	{
		return [
			'identifier' => $this->identifier,
			'type' => $this->type,
			'scope' => $this->scope,
			'value' => $this->value,
			'line' => $this->line,
			'column' => $this->column,
		];
	}
}

class SymbolTable
{
	/** @var SymbolEntry[] */
	private static array $symbols = [];

	public static function clear(): void
	{
		self::$symbols = [];
	}

	public static function addSymbol(
		string $identifier,
		string $type,
		string $scope,
		string $value,
		int $line,
		int $column
	): void {
		self::$symbols[] = new SymbolEntry($identifier, $type, $scope, $value, $line, $column);
	}

	public static function addFromDeclaration(string $identifier, ValueWrapper $value, string $scope, ?Token $token = null): void
	{
		$line = $token?->getLine() ?? 0;
		$column = $token ? $token->getCharPositionInLine() + 1 : 0;

		self::addSymbol(
			$identifier,
			self::inferType($value),
			$scope,
			self::stringifyValue($value),
			$line,
			$column
		);
	}

	public static function count(): int
	{
		return count(self::$symbols);
	}

	public static function toArray(): array
	{
		return array_map(fn(SymbolEntry $symbol) => $symbol->toArray(), self::$symbols);
	}

	public static function renderHtmlReport(string $title = 'Symbols Report'): string
	{
		$rows = '';
		$total = self::count();

		if (empty(self::$symbols)) {
			$rows = '<tr><td colspan="6" class="empty">No symbols found.</td></tr>';
		} else {
			foreach (self::$symbols as $symbol) {
				$rows .= sprintf(
					'<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%d</td><td>%d</td></tr>',
					self::escape($symbol->identifier),
					self::escape($symbol->type),
					self::escape($symbol->scope),
					self::escape($symbol->value),
					$symbol->line,
					$symbol->column
				);
			}
		}

		$safeTitle = self::escape($title);

		return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{$safeTitle}</title>
	<style>
		:root {
			color-scheme: light;
			--bg: #f5f7f9;
			--surface: #ffffff;
			--border: #d5dde3;
			--text: #14202a;
			--muted: #596775;
			--head: #e9eff4;
		}

		* { box-sizing: border-box; }

		body {
			margin: 0;
			min-height: 100vh;
			font-family: "Segoe UI", Tahoma, sans-serif;
			background: linear-gradient(180deg, #fbfdff 0%, var(--bg) 100%);
			color: var(--text);
			padding: 24px;
		}

		.container {
			max-width: 1100px;
			margin: 0 auto;
			background: var(--surface);
			border: 1px solid var(--border);
			border-radius: 12px;
			padding: 20px;
			box-shadow: 0 10px 28px rgba(20, 32, 42, 0.08);
		}

		h1 {
			margin: 0 0 8px;
			font-size: 1.4rem;
		}

		p {
			margin: 0 0 16px;
			color: var(--muted);
		}

		table {
			width: 100%;
			border-collapse: collapse;
			border: 1px solid var(--border);
			border-radius: 10px;
			overflow: hidden;
		}

		th, td {
			text-align: left;
			padding: 10px 12px;
			border-bottom: 1px solid var(--border);
			font-size: 0.95rem;
			vertical-align: top;
		}

		th {
			background: var(--head);
			font-weight: 600;
		}

		tbody tr:hover {
			background: #f7fafc;
		}

		.empty {
			text-align: center;
			color: var(--muted);
			font-style: italic;
		}

		@media (max-width: 780px) {
			body { padding: 12px; }
			.container { padding: 12px; }
			th, td { padding: 8px; font-size: 0.86rem; }
		}
	</style>
</head>
<body>
	<main class="container">
		<h1>{$safeTitle}</h1>
		<p>Total symbols: {$total}</p>
		<table>
			<thead>
				<tr>
					<th>Identifier</th>
					<th>Type</th>
					<th>Scope</th>
					<th>Value</th>
					<th>Line</th>
					<th>Column</th>
				</tr>
			</thead>
			<tbody>
				{$rows}
			</tbody>
		</table>
	</main>
</body>
</html>
HTML;
	}

	public static function writeHtmlReport(string $filePath, string $title = 'Symbols Report'): void
	{
		$directory = dirname($filePath);
		if (!is_dir($directory)) {
			mkdir($directory, 0777, true);
		}

		file_put_contents($filePath, self::renderHtmlReport($title));
	}

	private static function inferType(ValueWrapper $value): string
	{
		return match (true) {
			$value instanceof IntValue, $value instanceof IntConstValue => 'int',
			$value instanceof FloatValue, $value instanceof FloatConstValue => 'float',
			$value instanceof StringValue, $value instanceof StringConstValue => 'string',
			$value instanceof BoolValue, $value instanceof BoolConstValue => 'bool',
			$value instanceof RuneValue, $value instanceof RuneConstValue => 'rune',
			$value instanceof ArrayValue => $value->type,
			$value instanceof FunctionValue => 'function',
			$value instanceof NilValue => 'nil',
			$value instanceof VoidValue => 'void',
			default => 'unknown',
		};
	}

	private static function stringifyValue(ValueWrapper $value): string
	{
		return match (true) {
			$value instanceof IntValue,
			$value instanceof IntConstValue,
			$value instanceof FloatValue,
			$value instanceof FloatConstValue => (string) $value->value,
			$value instanceof StringValue,
			$value instanceof StringConstValue => $value->value,
			$value instanceof BoolValue,
			$value instanceof BoolConstValue => $value->value ? 'true' : 'false',
			$value instanceof RuneValue,
			$value instanceof RuneConstValue => $value->value,
			$value instanceof ArrayValue => self::stringifyArrayValue($value),
			// Functions are listed without runtime value in the symbols report.
			$value instanceof FunctionValue => '',
			$value instanceof NilValue => 'nil',
			$value instanceof VoidValue => 'void',
			$value instanceof InstanceValue => 'instance',
			default => get_class($value),
		};
	}

	private static function stringifyArrayValue(ArrayValue $arrayValue): string
	{
		$properties = $arrayValue->array->Properties;

		uksort($properties, static function ($a, $b): int {
			return ((int) $a) <=> ((int) $b);
		});

		$items = [];
		foreach ($properties as $item) {
			if ($item instanceof ValueWrapper) {
				$items[] = self::stringifyCollectionValue($item);
			}
		}

		return '{' . implode(', ', $items) . '}';
	}

	private static function stringifyCollectionValue(ValueWrapper $value): string
	{
		return match (true) {
			$value instanceof ArrayValue => self::stringifyArrayValue($value),
			$value instanceof IntValue,
			$value instanceof IntConstValue,
			$value instanceof FloatValue,
			$value instanceof FloatConstValue => (string) $value->value,
			$value instanceof BoolValue,
			$value instanceof BoolConstValue => $value->value ? 'true' : 'false',
			$value instanceof StringValue,
			$value instanceof StringConstValue => '"' . $value->value . '"',
			$value instanceof RuneValue,
			$value instanceof RuneConstValue => "'" . $value->value . "'",
			$value instanceof NilValue => 'nil',
			$value instanceof VoidValue => 'void',
			$value instanceof FunctionValue => 'function',
			$value instanceof InstanceValue => 'instance',
			default => get_class($value),
		};
	}

	private static function escape(string $value): string
	{
		return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
}
