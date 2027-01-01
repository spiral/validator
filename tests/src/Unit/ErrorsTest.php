<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Spiral\Validator\Validator;
use Testo\Assert;
use Testo\Test;

#[Test]
final class ErrorsTest extends BaseTestCase
{
    public function testHasError(): void
    {
        /**
         * @var Validator $validator
         */
        $validator = $this->validation->validate([], ['name' => ['type::notEmpty']]);
        Assert::true($validator->hasError('name'));
    }

    public function testMultipleErrors(): void
    {
        /**
         * @var Validator $validator
         */
        $validator = $this->validation->validate(
            [
                'name' => 'email',
            ],
            [
                'name' => [
                    'notEmpty',
                    'email',
                    ['string::regexp', '/^email@domain\.com$/'],
                ],
            ],
        );

        Assert::same($validator->getErrors()['name'], 'Must be a valid email address.');
    }
}
