<?php

namespace App\Modules\TransactionModules\v1\Payroll\Services;

use InvalidArgumentException;

/**
 * Small recursive-descent arithmetic evaluator. It never calls eval().
 * Supports numbers, variables, + - * / %, parentheses and the functions
 * MIN, MAX, ROUND, CEIL, FLOOR and ABS.
 */
class SafeFormulaEvaluator
{
    private array $tokens = [];

    private int $position = 0;

    private array $variables = [];

    public function evaluate(string $expression, array $variables = []): float
    {
        $this->variables = [];
        foreach ($variables as $name => $value) {
            $this->variables[strtoupper((string) $name)] = (float) $value;
        }

        $this->tokens = $this->tokenize($expression);
        $this->position = 0;

        if ($this->tokens === []) {
            return 0.0;
        }

        $value = $this->parseExpression();
        if ($this->position < count($this->tokens)) {
            throw new InvalidArgumentException('Unexpected token in formula: '.$this->tokens[$this->position]['value']);
        }

        return (float) $value;
    }

    private function tokenize(string $expression): array
    {
        $pattern = '/\s*(\d+(?:\.\d+)?|[A-Za-z_][A-Za-z0-9_]*|[+\-*\/%^(),])/';
        preg_match_all($pattern, $expression, $matches);
        $tokens = [];
        foreach ($matches[1] as $token) {
            if (is_numeric($token)) {
                $tokens[] = ['type' => 'number', 'value' => (float) $token];
            } elseif (preg_match('/^[A-Za-z_]/', $token)) {
                $tokens[] = ['type' => 'ident', 'value' => strtoupper($token)];
            } else {
                $tokens[] = ['type' => 'op', 'value' => $token];
            }
        }

        return $tokens;
    }

    private function peek(): ?array
    {
        return $this->tokens[$this->position] ?? null;
    }

    private function consume(): array
    {
        return $this->tokens[$this->position++];
    }

    private function parseExpression(): float
    {
        $value = $this->parseTerm();
        while (($token = $this->peek()) && $token['type'] === 'op' && in_array($token['value'], ['+', '-'], true)) {
            $op = $this->consume()['value'];
            $right = $this->parseTerm();
            $value = $op === '+' ? $value + $right : $value - $right;
        }

        return $value;
    }

    private function parseTerm(): float
    {
        $value = $this->parsePower();
        while (($token = $this->peek()) && $token['type'] === 'op' && in_array($token['value'], ['*', '/', '%'], true)) {
            $op = $this->consume()['value'];
            $right = $this->parsePower();
            $value = match ($op) {
                '*' => $value * $right,
                '/' => $right == 0.0 ? throw new InvalidArgumentException('Division by zero in formula.') : $value / $right,
                '%' => $right == 0.0 ? throw new InvalidArgumentException('Modulo by zero in formula.') : fmod($value, $right),
            };
        }

        return $value;
    }

    private function parsePower(): float
    {
        $value = $this->parseUnary();
        if (($token = $this->peek()) && $token['type'] === 'op' && $token['value'] === '^') {
            $this->consume();

            return $value ** $this->parsePower();
        }

        return $value;
    }

    private function parseUnary(): float
    {
        $token = $this->peek();
        if ($token && $token['type'] === 'op' && in_array($token['value'], ['+', '-'], true)) {
            $this->consume();

            return $token['value'] === '-' ? -$this->parseUnary() : $this->parseUnary();
        }

        return $this->parsePrimary();
    }

    private function parsePrimary(): float
    {
        $token = $this->peek();
        if (! $token) {
            throw new InvalidArgumentException('Unexpected end of formula.');
        }

        if ($token['type'] === 'number') {
            $this->consume();

            return (float) $token['value'];
        }

        if ($token['type'] === 'ident') {
            $this->consume();
            $name = $token['value'];
            if ($this->peek() && $this->peek()['value'] === '(') {
                $this->consume();
                $args = [];
                if ($this->peek() && $this->peek()['value'] !== ')') {
                    $args[] = $this->parseExpression();
                    while ($this->peek() && $this->peek()['value'] === ',') {
                        $this->consume();
                        $args[] = $this->parseExpression();
                    }
                }
                if (! $this->peek() || $this->peek()['value'] !== ')') {
                    throw new InvalidArgumentException('Missing closing parenthesis in formula.');
                }
                $this->consume();

                return $this->callFunction($name, $args);
            }

            if (! array_key_exists($name, $this->variables)) {
                return 0.0;
            }

            return $this->variables[$name];
        }

        if ($token['value'] === '(') {
            $this->consume();
            $value = $this->parseExpression();
            if (! $this->peek() || $this->peek()['value'] !== ')') {
                throw new InvalidArgumentException('Missing closing parenthesis in formula.');
            }
            $this->consume();

            return $value;
        }

        throw new InvalidArgumentException('Unexpected token in formula: '.$token['value']);
    }

    private function callFunction(string $name, array $args): float
    {
        return match ($name) {
            'MIN' => $args === [] ? 0.0 : min($args),
            'MAX' => $args === [] ? 0.0 : max($args),
            'ABS' => abs($args[0] ?? 0.0),
            'ROUND' => round($args[0] ?? 0.0, (int) ($args[1] ?? 0)),
            'CEIL' => ceil($args[0] ?? 0.0),
            'FLOOR' => floor($args[0] ?? 0.0),
            default => throw new InvalidArgumentException("Unknown function in formula: {$name}"),
        };
    }
}
