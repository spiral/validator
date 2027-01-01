<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Spiral\Validator\Exception\ParserException;
use Testo\Assert;
use Testo\Expect;
use Testo\Test;

#[Test]
final class ParserTest extends BaseTestCase
{
    public function testClosure(): void
    {
        $validator = $this->validation->validate([
            'name' => 'string',
        ], [
            'name' => [
                static function () {
                    return false;
                },
            ],
        ]);

        Assert::false($validator->isValid());
    }

    public function testParseError(): void
    {
        Expect::exception(ParserException::class);

        $validator = $this->validation->validate([
            'name' => 'string',
        ], [
            'name' => [
                [],
            ],
        ]);

        Assert::false($validator->isValid());
    }

    public function testArgumentsJsonCannotEncode(): void
    {
        $rules = [
            'value' => [
                ['in_array', [1, \INF], 'error' => 'Out of range.'],
                ['in_array', [1, \NAN], 'error' => "Invalid \xFF value."],
            ],
        ];

        Assert::true($this->validation->validate(['value' => 1], $rules)->isValid());
        Assert::false($this->validation->validate(['value' => 2], $rules)->isValid());
    }
}
