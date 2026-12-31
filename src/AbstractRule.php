<?php

declare(strict_types=1);

namespace Spiral\Validator;

abstract class AbstractRule implements RuleInterface
{
    /** @var \SplObjectStorage<ConditionInterface, array|null>|array|null */
    private array|\SplObjectStorage|null $conditions = null;

    /**
     * @param \SplObjectStorage<ConditionInterface, array|null>|null $conditions
     */
    #[\Override]
    public function withConditions(?\SplObjectStorage $conditions = null): RuleInterface
    {
        $rule = clone $this;
        $rule->conditions = $conditions;

        return $rule;
    }

    #[\Override]
    public function hasConditions(): bool
    {
        return !empty($this->conditions);
    }

    #[\Override]
    public function getConditions(): \Generator
    {
        if (empty($this->conditions)) {
            return;
        }

        foreach ($this->conditions as $condition) {
            yield $condition->withOptions($this->conditions->offsetGet($condition));
        }
    }
}
