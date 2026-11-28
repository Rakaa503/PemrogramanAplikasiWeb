<?php

declare(strict_types=1);

final class ApiValidator
{
    private array $errors = [];
    private array $validated = [];

    public function __construct(
        private readonly array $data
    ) {}

    public function validate(array $rules): self
    {
        foreach ($rules as $field => $ruleList) {
            $ruleList = is_string($ruleList)
                ? explode('|', $ruleList)
                : $ruleList;

            $value = $this->data[$field] ?? null;
            $exists = array_key_exists($field, $this->data);

            if (in_array('nullable', $ruleList, true) && (!$exists || $value === null || $value === '')) {
                continue;
            }

            foreach ($ruleList as $rule) {
                if ($rule === 'nullable') {
                    continue;
                }

                if ($rule === 'required') {
                    if (!$exists || $value === null || $value === '') {
                        $this->addError($field, "$field is required");
                        break;
                    }

                    continue;
                }

                if (!$exists || $value === null || $value === '') {
                    continue;
                }

                if ($rule === 'string' && !is_string($value)) {
                    $this->addError($field, "$field must be a string");
                }

                if ($rule === 'email' && (!is_string($value) || !filter_var($value, FILTER_VALIDATE_EMAIL))) {
                    $this->addError($field, "$field must be a valid email");
                }

                if ($rule === 'integer' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $this->addError($field, "$field must be an integer");
                }

                if (str_starts_with($rule, 'min:')) {
                    $min = (float) substr($rule, 4);

                    if (is_numeric($value) && !is_string($value)) {
                        if ((float) $value < $min) {
                            $this->addError($field, "$field must be at least $min");
                        }
                    } elseif (is_string($value) && mb_strlen($value) < $min) {
                        $this->addError($field, "$field must contain at least $min characters");
                    }
                }

                if (str_starts_with($rule, 'max:')) {
                    $max = (float) substr($rule, 4);

                    if (is_numeric($value) && !is_string($value)) {
                        if ((float) $value > $max) {
                            $this->addError($field, "$field must not exceed $max");
                        }
                    } elseif (is_string($value) && mb_strlen($value) > $max) {
                        $this->addError($field, "$field must not exceed $max characters");
                    }
                }

                if (str_starts_with($rule, 'in:')) {
                    $allowed = explode(',', substr($rule, 3));

                    if (!in_array((string) $value, $allowed, true)) {
                        $this->addError($field, "$field contains an invalid value");
                    }
                }
            }

            if (!isset($this->errors[$field]) && $exists) {
                $this->validated[$field] = $value;
            }
        }

        return $this;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
        unset($this->validated[$field]);
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validated(): array
    {
        return $this->validated;
    }
}
