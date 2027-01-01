<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit\Checkers;

use Spiral\Validator\Checker\StringChecker;
use Testo\Assert;
use Testo\Data\DataProvider;
use Testo\Test;

#[Test]
final class StringsTest
{
    public static function dataEmpty(): iterable
    {
        yield ['', true];
        yield ["   \n     \t      ", true];
        yield ['1', false];
        yield ['0', false];
        //not string
        yield [null, false];
        yield [1, false];
        yield [1.0, false];
        yield [[], false];
        yield [new \stdClass(), false];
    }

    public static function dataNotEmpty(): iterable
    {
        yield ['', false];
        yield ["   \n     \t      ", false];
        yield ['1', true];
        yield ['0', true];
        //not string
        yield [null, false];
        yield [1, false];
        yield [1.0, false];
        yield [[], false];
        yield [new \stdClass(), false];
    }

    public static function dataUppercase(): iterable
    {
        yield ['USD', true];
        yield ['RU', true];
        yield ['ISO-4217', true];
        yield ['ПРИВЕТ', true];
        // no cased characters at all
        yield ['', true];
        yield ['123', true];
        yield ['😀', true];

        yield ['usd', false];
        yield ['Usd', false];
        yield ['USd', false];
        yield ['Привет', false];
        //not string
        yield [null, false];
        yield [1, false];
        yield [1.0, false];
        yield [[], false];
        yield [new \stdClass(), false];
    }

    public static function dataLowercase(): iterable
    {
        yield ['my-slug', true];
        yield ['index.html', true];
        yield ['code-reviewer', true];
        yield ['привет', true];
        // no cased characters at all
        yield ['', true];
        yield ['123', true];
        yield ['😀', true];

        yield ['My-Slug', false];
        yield ['SLUG', false];
        yield ['slUg', false];
        yield ['Привет', false];
        //not string
        yield [null, false];
        yield [1, false];
        yield [1.0, false];
        yield [[], false];
        yield [new \stdClass(), false];
    }

    public function testShorter(): void
    {
        $checker = new StringChecker();

        Assert::false($checker->shorter('abc', 2));
        Assert::false($checker->shorter('абв', 2));

        Assert::true($checker->shorter('abc', 3));
        Assert::true($checker->shorter('абв', 3));

        Assert::true($checker->shorter('abc', 4));
        Assert::true($checker->shorter('абв', 4));

        Assert::false($checker->shorter(null, 4));
        Assert::false($checker->shorter([], 4));
    }

    public function testLonger(): void
    {
        $checker = new StringChecker();

        Assert::true($checker->longer('abc', 2));
        Assert::true($checker->longer('абв', 2));

        Assert::true($checker->longer('abc', 3));
        Assert::true($checker->longer('абв', 3));

        Assert::false($checker->longer('abc', 4));
        Assert::false($checker->longer('абв', 4));

        Assert::false($checker->longer(null, 4));
        Assert::false($checker->longer([], 4));
    }

    public function testLength(): void
    {
        $checker = new StringChecker();

        Assert::true($checker->length('abc', 3));
        Assert::true($checker->length('абв', 3));

        Assert::false($checker->length('abc', 5));
        Assert::false($checker->length('абв', 5));

        Assert::false($checker->length(null, 5));
        Assert::false($checker->length([], 2));
    }

    public function testRange(): void
    {
        $checker = new StringChecker();

        Assert::true($checker->range('abc', 2, 4));
        Assert::true($checker->range('абв', 1, 100));

        Assert::true($checker->range('abc', 0, 3));
        Assert::true($checker->range('абв', 3, 20));

        Assert::false($checker->range('abc', 5, 10));
        Assert::false($checker->range('абв', 0, 2));

        Assert::false($checker->range(null, 0, 2));
        Assert::false($checker->range([], 0, 2));
    }

    public function testRegexp(): void
    {
        $checker = new StringChecker();

        Assert::true($checker->regexp('abc', '/^abc$/'));
        Assert::true($checker->regexp('AbCdE---', '/^ab[dEC]{3}/i'));

        Assert::false($checker->regexp('cba', '/^abc$/'));
        Assert::false($checker->regexp('AbCfE---', '/^ab[dEC]{3}/i'));

        Assert::false($checker->regexp(null, '/^abc$/'));
        Assert::false($checker->regexp([], '/^ab[dEC]{3}/i'));
    }

    #[DataProvider('dpShorterBytes')]
    public function testShorterBytes(mixed $text, int $val, bool $expected = true): void
    {
        Assert::equals((new StringChecker())->shorterBytes($text, $val), $expected);
    }

    public function dpShorterBytes(): iterable
    {
        yield ['abc', 2, false];
        yield ['abc', 3, true];

        yield ['абв', 2, false];
        yield ['абв', 3, false];
        yield ['абв', 4, false];
        yield ['абв', 6, true];

        yield ['😀', 2, false];
        yield ['😀', 3, false];
        yield ['😀', 4, true];

        yield [null, 0, false];
        yield [[], 0, false];
    }

    #[DataProvider('dpLongerBytes')]
    public function testLongerBytes(mixed $text, int $val, bool $expected = true): void
    {
        Assert::equals((new StringChecker())->longerBytes($text, $val), $expected);
    }

    public function dpLongerBytes(): iterable
    {
        yield ['a', 2, false];
        yield ['ab', 2, true];

        yield ['а', 1, true];
        yield ['а', 2, true];
        yield ['аб', 3, true];
        yield ['аб', 4, true];
        yield ['аб', 5, false];

        yield ['😀', 1, true];
        yield ['😀', 2, true];
        yield ['😀', 3, true];
        yield ['😀', 4, true];
        yield ['😀', 5, false];

        yield [null, 0, false];
        yield [[], 0, false];
    }

    #[DataProvider('dpLengthBytes')]
    public function testLengthBytes(mixed $text, int $val, bool $expected = true): void
    {
        Assert::equals((new StringChecker())->lengthBytes($text, $val), $expected);
    }

    public function dpLengthBytes(): iterable
    {
        yield ['a', 1, true];
        yield ['ab', 2, true];
        yield ['ab', 1, false];

        yield ['а', 1, false];
        yield ['а', 2, true];
        yield ['аб', 4, true];
        yield ['абв', 6, true];
        yield ['абв', 5, false];

        yield ['😀', 1, false];
        yield ['😀', 4, true];

        yield [null, 0, false];
        yield [[], 0, false];
    }

    #[DataProvider('dbRangeBytes')]
    public function testRangeBytes(mixed $text, int $v1, int $v2, bool $expected = true): void
    {
        Assert::equals((new StringChecker())->rangeBytes($text, $v1, $v2), $expected);
    }

    public function dbRangeBytes(): iterable
    {
        yield ['abc', 2, 6, true];
        yield ['abc', 0, 3, true];
        yield ['abc', 5, 10, false];

        yield ['абв', 1, 100, true];
        yield ['абв', 3, 20, true];
        yield ['абв', 0, 6, true];

        yield ['😀', 0, 2, false];
        yield ['😀', 0, 4, true];
        yield ['😀', 4, 4, true];

        yield [null, 0, 2, false];
        yield [[], 0, 2, false];
    }

    #[DataProvider('dataUppercase')]
    public function testUppercase(mixed $value, bool $expectedResult): void
    {
        Assert::same((new StringChecker())->uppercase($value), $expectedResult);
    }

    #[DataProvider('dataLowercase')]
    public function testLowercase(mixed $value, bool $expectedResult): void
    {
        Assert::same((new StringChecker())->lowercase($value), $expectedResult);
    }

    #[DataProvider('dataEmpty')]
    public function testEmpty(mixed $value, bool $expectedResult): void
    {
        Assert::same((new StringChecker())->empty($value), $expectedResult);
    }

    #[DataProvider('dataNotEmpty')]
    public function testNotEmpty(mixed $value, bool $expectedResult): void
    {
        Assert::same((new StringChecker())->notEmpty($value), $expectedResult);
    }
}
