<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Testo\Assert;
use Testo\Test;

#[Test]
final class ContextTest extends BaseTestCase
{
    public function testNoRules(): void
    {
        $validator = $this->validation->validate([], [], ['context']);
        Assert::same($validator->getContext(), ['context']);
    }
}
