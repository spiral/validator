<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Functional;

use Spiral\Filters\Exception\ValidationException;
use Spiral\Filters\InputInterface;
use Spiral\Validator\App\Request\FilterWithArrayMapping;
use Spiral\Validator\App\Request\SimpleFilter;
use Testo\Assert;
use Testo\Data\DataProvider;
use Testo\Expect;
use Testo\Test;

final class ValidationTest extends BaseTestCase
{
    public static function requestsSuccessProvider(): \Traversable
    {
        yield [SimpleFilter::class, ['username' => 'foo', 'email' => 'foo@gmail.com']];
        yield [FilterWithArrayMapping::class, ['username' => 'foo', 'email' => 'foo@gmail.com']];
    }

    public static function requestsErrorProvider(): \Traversable
    {
        yield [SimpleFilter::class, ['email' => 'foo@gmail.com']];
        yield [SimpleFilter::class, ['username' => 'foo']];
        yield [SimpleFilter::class, ['username' => 'foo', 'email' => 'foo']];

        yield [FilterWithArrayMapping::class, ['email' => 'foo@gmail.com']];
        yield [FilterWithArrayMapping::class, ['username' => 'foo']];
        yield [FilterWithArrayMapping::class, ['username' => 'foo', 'email' => 'foo']];
    }

    #[DataProvider('requestsSuccessProvider')]
    #[Test]
    public function testValidationSuccess(string $filterClass, array $data): void
    {
        $this->getContainer()->bind(InputInterface::class, $this->initInputScope($data));

        $filter = $this->getContainer()->get($filterClass);

        Assert::same($filter->getData(), $data);
    }

    #[DataProvider('requestsErrorProvider')]
    #[Test]
    public function testValidationError(string $filterClass, array $data): void
    {
        $this->getContainer()->bind(InputInterface::class, $this->initInputScope($data));

        Expect::exception(ValidationException::class);
        $this->getContainer()->get($filterClass);
    }

    private function initInputScope(array $data): InputInterface
    {
        return new class($data) implements InputInterface {
            public function __construct(
                private array $data,
            ) {}

            public function withPrefix(string $prefix, bool $add = true): InputInterface
            {
                return $this;
            }

            public function getValue(string $source, ?string $name = null): mixed
            {
                return $this->data[$name] ?? null;
            }

            public function hasValue(string $source, string $name): bool
            {
                return isset($this->data);
            }
        };
    }
}
