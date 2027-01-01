<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Testo\Assert;
use Testo\Test;

#[Test]
final class EmptyTest extends BaseTestCase
{
    public function testNoRules(): void
    {
        $result = $this->validation->validate([], []);
        Assert::true($result->isValid());
        Assert::same($result->getErrors(), []);

        $result = $this->validation->validate(['email' => 'user@example.com'], []);
        Assert::true($result->isValid());
        Assert::same($result->getErrors(), []);
    }

    public function testNotEmpty(): void
    {
        $result = $this->validation->validate([], ['name' => ['type::notEmpty']]);
        Assert::false($result->isValid());
        Assert::same($result->getErrors(), ['name' => 'This value is required.']);

        $result = $this->validation->validate(['name' => null], ['name' => ['type::notEmpty']]);
        Assert::false($result->isValid());

        $result = $this->validation->validate(['name' => ''], ['name' => ['type::notEmpty']]);
        Assert::false($result->isValid());

        $result = $this->validation->validate(['name' => 'John Doe'], ['name' => ['type::notEmpty']]);
        Assert::true($result->isValid());
    }

    public function testNotEmptyShorter(): void
    {
        $result = $this->validation->validate([], ['name' => 'notEmpty']);
        Assert::false($result->isValid());
        Assert::same($result->getErrors(), ['name' => 'This value is required.']);

        $result = $this->validation->validate(['name' => null], ['name' => 'notEmpty']);
        Assert::false($result->isValid());

        $result = $this->validation->validate(['name' => ''], ['name' => 'notEmpty']);
        Assert::false($result->isValid());

        $result = $this->validation->validate(['name' => 'John Doe'], ['name' => 'notEmpty']);
        Assert::true($result->isValid());
    }
}
