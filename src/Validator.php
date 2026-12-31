<?php

declare(strict_types=1);

namespace Spiral\Validator;

use Spiral\Validation\ValidatorInterface;

final class Validator extends AbstractValidator
{
    public function __construct(
        private array $data,
        array $rules,
        mixed $context,
        RulesInterface $ruleProvider,
    ) {
        parent::__construct($rules, $context, $ruleProvider);
    }

    #[\Override]
    public function withData(mixed $data): ValidatorInterface
    {
        $validator = clone $this;
        $validator->data = $data;

        return $validator;
    }

    #[\Override]
    public function getValue(string $field, mixed $default = null): mixed
    {
        $value = $this->data[$field] ?? $default;

        if (\is_object($value) && \method_exists($value, 'getValue')) {
            return $value->getValue();
        }

        return $value;
    }

    #[\Override]
    public function hasValue(string $field): bool
    {
        return \array_key_exists($field, $this->data);
    }

    /**
     * Destruct the service.
     */
    #[\Override]
    public function __destruct()
    {
        unset($this->data);
        parent::__destruct();
    }
}
