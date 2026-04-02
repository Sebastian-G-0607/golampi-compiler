<?php

enum ErrorType: string
{
    case Lexical    = 'Lexical';
    case Syntactic  = 'Syntactic';
    case Semantic   = 'Semantic';
    case Fatal      = 'Fatal';
}

class InterpreterError
{
    public function __construct(
        public readonly ErrorType $type,
        public readonly string    $description,
        public readonly int       $line,
        public readonly int       $column,
    ) {}

    public function toArray(): array
    {
        return [
            'type'        => $this->type->value,
            'description' => $this->description,
            'line'        => $this->line,
            'column'      => $this->column,
        ];
    }

    public function __toString(): string
    {
        return "[{$this->type->value}] {$this->description} (line {$this->line}, column {$this->column})";
    }
}

class ErrorsTable
{
    private array $errors = [];

    public function add(InterpreterError $error): string
    {
        $this->errors[] = $error;
        return $this->formatError($error);
    }

    public function addLexical(string $description, int $line, int $column): string
    {
        return $this->add(new InterpreterError(ErrorType::Lexical, $description, $line, $column));
    }

    public function addSyntactic(string $description, int $line, int $column): string
    {
        return $this->add(new InterpreterError(ErrorType::Syntactic, $description, $line, $column));
    }

    public function addSemantic(string $description, int $line, int $column): string
    {
        return $this->add(new InterpreterError(ErrorType::Semantic, $description, $line, $column));
    }

    public function hasErrors(): bool
    {
        return count($this->errors) > 0;
    }

    public function count(): int
    {
        return count($this->errors);
    }

    public function getAll(): array
    {
        return $this->errors;
    }

    public function getByType(ErrorType $type): array
    {
        return array_values(
            array_filter($this->errors, fn(InterpreterError $e) => $e->type === $type)
        );
    }

    public function toArray(): array
    {
        return array_map(fn(InterpreterError $e) => $e->toArray(), $this->errors);
    }

    public function clear(): void
    {
        $this->errors = [];
    }

    public function renderHtmlReport(string $title = 'Errors Report'): string
    {
        $rows = '';

        if (empty($this->errors)) {
            $rows = '<tr><td colspan="4" class="empty">No errors found.</td></tr>';
        } else {
            foreach ($this->errors as $error) {
                $rows .= sprintf(
                    '<tr><td>%s</td><td>%s</td><td>%d</td><td>%d</td></tr>',
                    $this->escape($error->type->value),
                    $this->escape($error->description),
                    $error->line,
                    $error->column
                );
            }
        }

        $safeTitle = $this->escape($title);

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
            --bg: #f7f8fb;
            --surface: #ffffff;
            --border: #d9deea;
            --text: #172033;
            --muted: #5e687a;
            --head: #edf1f9;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(180deg, #fbfcff 0%, var(--bg) 100%);
            color: var(--text);
            padding: 24px;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 26px rgba(13, 24, 46, 0.08);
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
            overflow: hidden;
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 0.95rem;
        }

        th {
            background: var(--head);
            font-weight: 600;
        }

        tbody tr:hover {
            background: #f8faff;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            font-style: italic;
        }

        @media (max-width: 640px) {
            body { padding: 12px; }
            .container { padding: 12px; }
            th, td { padding: 8px; font-size: 0.88rem; }
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>{$safeTitle}</h1>
        <p>Total errors: {$this->count()}</p>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Description</th>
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

    public function writeHtmlReport(string $filePath, string $title = 'Errors Report'): void
    {
        $directory = dirname($filePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents($filePath, $this->renderHtmlReport($title));
    }

    private function formatError(InterpreterError $error): string
    {
        return "Error: [{$error->type->value}] {$error->description} (line {$error->line}, column {$error->column})\n";
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function formatAllErrors(): string
    {
        $output = '';
        foreach ($this->errors as $error) {
            $output .= $this->formatError($error);
        }
        return $output;
    }
}
