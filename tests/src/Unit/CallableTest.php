<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Spiral\Validator\Checker\TypeChecker;
use Spiral\Validator\Tests\Unit\Fixtures\Check;
use Spiral\Validator\Tests\Unit\Fixtures\TestChecker;
use Spiral\Validator\Tests\Unit\Fixtures\Value;
use Testo\Assert;
use Testo\Test;

#[Test]
final class CallableTest extends BaseTestCase
{
    public const CONFIG = [
        'checkers' => [
            'type' => TypeChecker::class,
            'test' => TestChecker::class,
        ],
        'aliases'  => [
            'notEmpty' => 'type::notEmpty',
        ],
    ];

    public static function check($value): bool
    {
        return false;
    }

    public function testInArray(): void
    {
        $this->assertValid([
            'i' => 'value',
        ], [
            'i' => [
                ['in_array', ['value', 'other']],
            ],
        ]);

        $this->assertNotValid('i', [
            'i' => 'third',
        ], [
            'i' => [
                ['in_array', ['value', 'other']],
            ],
        ]);
    }

    public function testInArrayAccessor(): void
    {
        $this->assertValid([
            'i' => new Value('value'),
        ], [
            'i' => [
                ['in_array', ['value', 'other']],
            ],
        ]);

        $this->assertNotValid('i', [
            'i' => new Value('third'),
        ], [
            'i' => [
                ['in_array', ['value', 'other']],
            ],
        ]);
    }

    public function testEmptyInArray(): void
    {
        $this->assertValid([
        ], [
            'i' => [
                ['in_array', ['value', 'other']],
            ],
        ]);

        $this->assertNotValid('i', [
        ], [
            'i' => [
                ['notEmpty'],
                ['in_array', ['value', 'other']],
            ],
        ]);

        $this->assertNotValid('i', [
            'i' => null,
        ], [
            'i' => [
                ['notEmpty'],
                ['in_array', ['value', 'other']],
            ],
        ]);
    }

    public function testDefaultMessage(): void
    {
        $v = $this->validation->validate([
            'i' => 'third',
        ], [
            'i' => [
                ['in_array', ['value', 'other']],
            ],
        ]);

        Assert::same($v->getErrors()['i'], 'The condition `in_array` was not met.');
    }

    public function testDefaultMessageStatic(): void
    {
        $v = $this->validation->validate([
            'i' => 'third',
        ], [
            'i' => [
                [[Check::class, 'check']],
            ],
        ]);

        Assert::same($v->getErrors()['i'], 'The condition `Spiral\Validator\Tests\Unit\Fixtures\Check::check` was not met.');
    }

    public function testDefaultMessageRuntime(): void
    {
        $v = $this->validation->validate([
            'i' => 'third',
        ], [
            'i' => [
                [[$this, 'check']],
            ],
        ]);

        Assert::same($v->getErrors()['i'], 'The condition `Spiral\Validator\Tests\Unit\CallableTest::check` was not met.');
    }

    public function testDefaultMethodClosure(): void
    {
        $v = $this->validation->validate([
            'i' => 'third',
        ], [
            'i' => static function () {
                return false;
            },
        ]);

        Assert::same($v->getErrors()['i'], 'The condition `~user-defined~` was not met.');
    }

    public function testCustomMessage(): void
    {
        $v = $this->validation->validate([
            'i' => 'third',
        ], [
            'i' => [
                ['notEmpty'],
                ['in_array', ['value', 'other'], 'msg' => 'error'],
            ],
        ]);

        Assert::same($v->getErrors()['i'], 'error');
    }

    public function testCheckerDefault(): void
    {
        $validator = $this->validation->validate(
            ['i' => 'value'],
            ['i' => 'test:test'],
        );

        Assert::same($validator->getErrors(), ['i' => 'The condition `test` was not met.']);
    }

    public function testCheckerByCallableClass(): void
    {
        $validator = $this->validation->validate(
            [
                'i' => 'value',
            ],
            [
                'i' => [
                    [
                        [TestChecker::class, 'test'],
                        'err' => 'ERROR',
                    ],
                ],
            ],
        );

        Assert::same($validator->getErrors(), ['i' => 'ERROR']);
    }

    public function testCheckerByCallableObject(): void
    {
        $checker = new TestChecker();
        $validator = $this->validation->validate(
            ['i' => 'value'],
            [
                'i' => [
                    [[$checker, 'test'], 'err' => 'ERROR'],
                ],
            ],
        );

        Assert::same($validator->getErrors(), ['i' => 'ERROR']);
    }
}
