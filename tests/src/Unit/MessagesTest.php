<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Testo\Assert;
use Testo\Test;

#[Test]
final class MessagesTest extends BaseTestCase
{
    public function testDefault(): void
    {
        $validator = $this->validation->validate([], ['name' => ['type::notEmpty']]);
        Assert::same($validator->getErrors(), ['name' => 'This value is required.']);
    }

    public function testWithData(): void
    {
        $validator = $this->validation->validate([], ['name' => ['type::notEmpty']]);
        Assert::same($validator->getErrors(), ['name' => 'This value is required.']);

        $validator = $validator->withData([]);
        Assert::same($validator->getErrors(), ['name' => 'This value is required.']);

        $validator = $validator->withData(['name' => 'John']);
        Assert::blank($validator->getErrors());
    }

    public function testMessage(): void
    {
        $validator = $this->validation->validate([], [
            'name' => [
                ['type::notEmpty', 'message' => 'Value is empty.'],
            ],
        ]);
        Assert::same($validator->getErrors(), ['name' => 'Value is empty.']);
    }

    public function testMsg(): void
    {
        $validator = $this->validation->validate([], [
            'name' => [
                ['type::notEmpty', 'msg' => 'Value is empty.'],
            ],
        ]);
        Assert::same($validator->getErrors(), ['name' => 'Value is empty.']);
    }

    public function testError(): void
    {
        $validator = $this->validation->validate([], [
            'name' => [
                ['type::notEmpty', 'error' => 'Value is empty.'],
            ],
        ]);
        Assert::same($validator->getErrors(), ['name' => 'Value is empty.']);
    }

    public function testErr(): void
    {
        $validator = $this->validation->validate([], [
            'name' => [
                ['type::notEmpty', 'err' => 'Value is empty.'],
            ],
        ]);
        Assert::same($validator->getErrors(), ['name' => 'Value is empty.']);
    }
}
