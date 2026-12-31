<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Spiral\Validator\Exception\ParserException;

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

        $this->assertFalse($validator->isValid());
    }

    public function testParseError(): void
    {
        $this->expectException(ParserException::class);

        $validator = $this->validation->validate([
            'name' => 'string',
        ], [
            'name' => [
                [],
            ],
        ]);

        $this->assertFalse($validator->isValid());
    }

    public function testArgumentsJsonCannotEncode(): void
    {
        $rules = [
            'value' => [
                ['in_array', [1, \INF], 'error' => 'Out of range.'],
                ['in_array', [1, \NAN], 'error' => "Invalid \xFF value."],
            ],
        ];

        $this->assertTrue($this->validation->validate(['value' => 1], $rules)->isValid());
        $this->assertFalse($this->validation->validate(['value' => 2], $rules)->isValid());
    }
}
