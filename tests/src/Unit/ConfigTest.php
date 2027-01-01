<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit;

use Spiral\Core\Container\Autowire;
use Spiral\Validation\Exception\ValidationException;
use Spiral\Validator\Config\ValidatorConfig;
use Testo\Assert;
use Testo\Expect;
use Testo\Test;

#[Test]
final class ConfigTest
{
    public function testHasChecker(): void
    {
        $config = new ValidatorConfig([
            'checkers' => [
                'checker' => self::class,
            ],
        ]);

        Assert::true($config->hasChecker('checker'));
        Assert::false($config->hasChecker('other'));
    }

    public function testHasCondition(): void
    {
        $config = new ValidatorConfig([
            'conditions' => [
                'condition' => self::class,
            ],
        ]);

        Assert::true($config->hasCondition('condition'));
        Assert::false($config->hasCondition('other'));
    }

    public function testGetChecker(): void
    {
        $config = new ValidatorConfig([
            'checkers' => [
                'checker' => self::class,
            ],
        ]);

        Assert::instanceOf($config->getChecker('checker'), Autowire::class);
    }

    public function testGetCondition(): void
    {
        $config = new ValidatorConfig([
            'conditions' => [
                'condition' => self::class,
            ],
        ]);

        Assert::instanceOf($config->getCondition('condition'), Autowire::class);
    }

    public function testGetCheckerException(): void
    {
        Expect::exception(ValidationException::class);

        $config = new ValidatorConfig([
            'checkers' => [
                'checker' => self::class,
            ],
        ]);

        $config->getChecker('other');
    }

    public function testGetConditionException(): void
    {
        Expect::exception(ValidationException::class);

        $config = new ValidatorConfig([
            'conditions' => [
                'condition' => self::class,
            ],
        ]);

        $config->getCondition('other');
    }

    public function testGetCheckerExtended(): void
    {
        $config = new ValidatorConfig([
            'checkers' => [
                'checker' => [
                    'class' => self::class,
                ],
            ],
        ]);

        Assert::instanceOf($config->getChecker('checker'), Autowire::class);
    }

    public function testGetConditionExtended(): void
    {
        $config = new ValidatorConfig([
            'conditions' => [
                'condition' => [
                    'class' => self::class,
                ],
            ],
        ]);

        Assert::instanceOf($config->getCondition('condition'), Autowire::class);
    }

    public function testGetCheckerExtendedWithOptions(): void
    {
        $config = new ValidatorConfig([
            'checkers' => [
                'checker' => [
                    'class'   => self::class,
                    'options' => [],
                ],
            ],
        ]);

        Assert::instanceOf($config->getChecker('checker'), Autowire::class);
    }

    public function testGetConditionWithOptions(): void
    {
        $config = new ValidatorConfig([
            'conditions' => [
                'condition' => [
                    'class'   => self::class,
                    'options' => [],
                ],
            ],
        ]);

        Assert::instanceOf($config->getCondition('condition'), Autowire::class);
    }

    public function testInvalid(): void
    {
        Expect::exception(ValidationException::class);

        $config = new ValidatorConfig([
            'checkers' => [
                'checker' => [],
            ],
        ]);

        $config->getChecker('checker');
    }

    public function testInvalidCondition(): void
    {
        Expect::exception(ValidationException::class);

        $config = new ValidatorConfig([
            'conditions' => [
                'condition' => [],
            ],
        ]);

        $config->getCondition('condition');
    }
}
