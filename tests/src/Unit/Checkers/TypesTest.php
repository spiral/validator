<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit\Checkers;

use Spiral\Validator\Checker\TypeChecker;
use Testo\Assert;
use Testo\Test;

#[Test]
final class TypesTest
{
    public function testNotNull(): void
    {
        $checker = new TypeChecker();

        Assert::true($checker->notNull('value'));
        Assert::true($checker->notNull(1));
        Assert::true($checker->notNull(0));
        Assert::true($checker->notNull('0'));
        Assert::true($checker->notNull(''));
        Assert::true($checker->notNull([]));

        Assert::true($checker->notNull(false));
        Assert::true($checker->notNull(true));
        Assert::true($checker->notNull(new \stdClass()));
        Assert::false($checker->notNull(null));
    }

    public function testNotEmpty(): void
    {
        $checker = new TypeChecker();

        Assert::equals($checker->notEmpty('value'), !empty('value'));
        Assert::equals($checker->notEmpty(1), !empty(1));
        Assert::equals($checker->notEmpty(0), !empty(0));
        Assert::equals($checker->notEmpty('0'), !empty('0'));
        Assert::equals($checker->notEmpty(''), !empty(''));
        Assert::equals($checker->notEmpty([]), !empty([]));

        Assert::equals($checker->notEmpty(false), !empty(false));
        Assert::equals($checker->notEmpty(true), !empty(true));
    }

    public function testNotEmptyStrings(): void
    {
        $checker = new TypeChecker();

        Assert::true($checker->notEmpty('abc'));
        Assert::true($checker->notEmpty(' ', false));

        Assert::false($checker->notEmpty(' '));
        Assert::false($checker->notEmpty(' ', true));
    }

    public function testBoolean(): void
    {
        $checker = new TypeChecker();

        Assert::true($checker->boolean(true));
        Assert::true($checker->boolean(false));
        Assert::true($checker->boolean(1));
        Assert::true($checker->boolean(0));

        Assert::false($checker->boolean('true'));
        Assert::false($checker->boolean('false'));
        Assert::false($checker->boolean('0'));
        Assert::false($checker->boolean('1'));
    }

    public function testBooleanStrict(): void
    {
        $checker = new TypeChecker();

        Assert::true($checker->boolean(true, true));
        Assert::true($checker->boolean(false, true));

        Assert::false($checker->boolean(1, true));
        Assert::false($checker->boolean(0, true));
        Assert::false($checker->boolean('true', true));
        Assert::false($checker->boolean('false', true));
        Assert::false($checker->boolean('0', true));
        Assert::false($checker->boolean('1', true));
    }
}
