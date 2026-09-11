<?php

declare(strict_types=1);

namespace App\Validators;

use App\Core\Database;
use PDO;

class Validator
{
    private array $data;
    private array $rules;
    private array $messages;
    private array $errors = [];

    public function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
        $this->run();
    }

    public static function make(array $data, array $rules, array $messages = []): self
    {
        return new self($data, $rules, $messages);
    }

    private function run(): void
    {
        foreach ($this->rules as $field => $fieldRules) {
            $rulesArray = is_string($fieldRules) ? explode('|', $fieldRules) : $fieldRules;
            $value = $this->data[$field] ?? null;

            foreach ($rulesArray as $rule) {
                $this->validateRule($field, $value, $rule, $rulesArray);
            }
        }
    }

    private function validateRule(string $field, mixed $value, string $rule, array $allRules = []): void
    {
        $params = [];
        if (str_contains($rule, ':')) {
            [$rule, $paramString] = explode(':', $rule, 2);
            $params = explode(',', $paramString);
        }

        $ruleNames = array_map(fn($r) => explode(':', $r, 2)[0], $allRules);
        $isExplicitNumeric = in_array('numeric', $ruleNames, true) || in_array('integer', $ruleNames, true);

        switch ($rule) {
            case 'required':
                if ($value === null || (is_string($value) && trim($value) === '') || (is_array($value) && empty($value))) {
                    $this->addError($field, $this->messages["{$field}.required"] ?? "The {$field} field is required.");
                }
                break;

            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, $this->messages["{$field}.email"] ?? "The {$field} must be a valid email address.");
                }
                break;

            case 'min':
                $min = (int) ($params[0] ?? 0);
                if ($isExplicitNumeric && is_numeric($value)) {
                    if ((float) $value < $min) {
                        $this->addError($field, $this->messages["{$field}.min"] ?? "The {$field} must be at least {$min}.");
                    }
                } elseif (is_string($value) && mb_strlen($value) < $min) {
                    $this->addError($field, $this->messages["{$field}.min"] ?? "The {$field} must be at least {$min} characters.");
                }
                break;

            case 'max':
                $max = (int) ($params[0] ?? 0);
                if ($isExplicitNumeric && is_numeric($value)) {
                    if ((float) $value > $max) {
                        $this->addError($field, $this->messages["{$field}.max"] ?? "The {$field} may not be greater than {$max}.");
                    }
                } elseif (is_string($value) && mb_strlen($value) > $max) {
                    $this->addError($field, $this->messages["{$field}.max"] ?? "The {$field} may not be greater than {$max} characters.");
                }
                break;

            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, $this->messages["{$field}.numeric"] ?? "The {$field} must be a number.");
                }
                break;

            case 'integer':
                if (!empty($value) && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->addError($field, $this->messages["{$field}.integer"] ?? "The {$field} must be an integer.");
                }
                break;

            case 'in':
                if (!empty($value) && !in_array((string) $value, $params, true)) {
                    $this->addError($field, $this->messages["{$field}.in"] ?? "The selected {$field} is invalid.");
                }
                break;

            case 'matches':
                $matchField = $params[0] ?? '';
                $matchValue = $this->data[$matchField] ?? null;
                if ($value !== $matchValue) {
                    $this->addError($field, $this->messages["{$field}.matches"] ?? "The {$field} does not match {$matchField}.");
                }
                break;

            case 'unique':
                $table = $params[0] ?? '';
                $column = $params[1] ?? $field;
                $exceptId = $params[2] ?? null;

                if (!empty($value) && $table !== '') {
                    $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = :val";
                    $queryParams = ['val' => $value];

                    if ($exceptId !== null && $exceptId !== '') {
                        $sql .= " AND `id` != :except_id";
                        $queryParams['except_id'] = $exceptId;
                    }

                    $exists = (int) Database::fetchColumn($sql, $queryParams);
                    if ($exists > 0) {
                        $this->addError($field, $this->messages["{$field}.unique"] ?? "The {$field} has already been taken.");
                    }
                }
                break;

            case 'exists':
                $table = $params[0] ?? '';
                $column = $params[1] ?? $field;

                if (!empty($value) && $table !== '') {
                    $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = :val";
                    $exists = (int) Database::fetchColumn($sql, ['val' => $value]);
                    if ($exists === 0) {
                        $this->addError($field, $this->messages["{$field}.exists"] ?? "The selected {$field} does not exist.");
                    }
                }
                break;
        }
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function first(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /**
     * Return only validated input fields that were defined in rules.
     */
    public function validated(): array
    {
        $result = [];
        foreach (array_keys($this->rules) as $field) {
            if (array_key_exists($field, $this->data)) {
                $result[$field] = $this->data[$field];
            }
        }
        return $result;
    }
}
