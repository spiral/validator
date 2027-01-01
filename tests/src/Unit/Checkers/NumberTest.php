<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit\Checkers;

use Spiral\Validator\Checker\NumberChecker;
use Testo\Assert;
use Testo\Test;

#[Test]
final class NumberTest
{
    public function testRange(): void
    {
        $checker = new NumberChecker();

        Assert::true($checker->range(10, 1, 100));
        Assert::true($checker->range(10, 10, 100));
        Assert::true($checker->range(10, 1, 10));

        Assert::true($checker->range(10.5, 1, 100));

        Assert::false($checker->range(10, 11, 100));
        Assert::false($checker->range(10, 10.1, 100));
        Assert::false($checker->range(10, 1, 9.99));

        Assert::false($checker->range(null, 10.1, 100));
        Assert::false($checker->range([], 1, 9.99));
    }

    public function testHigher(): void
    {
        $checker = new NumberChecker();

        Assert::true($checker->higher(10, 10));
        Assert::true($checker->higher(10, 9));
        Assert::true($checker->higher(10, 9.99));

        Assert::false($checker->higher(10, 11));

        Assert::false($checker->higher(null, 11));
        Assert::false($checker->higher([], 11));
    }

    public function testLower(): void
    {
        $checker = new NumberChecker();

        Assert::true($checker->lower(10, 11));
        Assert::true($checker->lower(10, 10.01));

        Assert::false($checker->lower(10, 9.99));

        Assert::false($checker->lower(null, 9.99));
        Assert::false($checker->lower([], 9.99));
    }
}
