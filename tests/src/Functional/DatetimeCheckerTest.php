<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Functional;

use Spiral\Validation\ValidationInterface;
use Testo\Assert;
use Testo\Test;

/**
 * @coversDefaultClass \Spiral\Validator\Checker\DatetimeChecker
 */
final class DatetimeCheckerTest extends BaseTestCase
{
    /**
     * @covers ::after
     */
    #[Test]
    public function testBeforeAfterErrorMessage(): void
    {
        /** @var ValidationInterface $v */
        $v = $this->getContainer()->get(ValidationInterface::class);
        Assert::notNull($v);
        $res = $v->validate(
            [
                'dateBefore' => '2024-12-12',
                'dateAfter' => '2004-01-01',
            ],
            [
                'dateBefore' => [
                    ['datetime::before', 'dateAfter'],
                ],
                'dateAfter' => [
                    ['datetime::after', 'dateBefore'],
                ],
            ],
        );
        Assert::false($res->isValid());
        Assert::equals($res->getErrors(), [
            'dateBefore' => 'Value dateBefore should come before value dateAfter.',
            'dateAfter' => 'Value dateAfter should come after value dateBefore.',
        ]);
    }
}
