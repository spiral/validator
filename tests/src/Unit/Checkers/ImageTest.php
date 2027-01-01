<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit\Checkers;

use Spiral\Files\Files;
use Spiral\Files\FilesInterface;
use Spiral\Validator\Tests\Unit\BaseTestCase;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

#[Test]
final class ImageTest extends BaseTestCase
{
    private $files;

    public function testValid(): void
    {
        $file = __DIR__ . '/fixtures/sample-1.jpg';

        $this->assertValid([
            'i' => $file,
        ], [
            'i' => ['image:valid'],
        ]);

        $this->assertValid([
            'i' => $file,
        ], [
            'i' => [['image:type', 'jpeg']],
        ]);

        $this->assertNotValid('i', [
            'i' => $file,
        ], [
            'i' => [['image:type', 'png']],
        ]);

        $this->assertNotValid('i', [
            'i' => null,
        ], [
            'i' => ['image:valid'],
        ]);

        $this->assertNotValid('i', [
            'i' => [],
        ], [
            'i' => ['image:valid'],
        ]);

        $file = __DIR__ . '/fixtures/sample-2.png';

        $this->assertValid([
            'i' => $file,
        ], [
            'i' => ['image:valid'],
        ]);

        $file = __DIR__ . '/fixtures/sample-3.gif';

        $this->assertValid([
            'i' => $file,
        ], [
            'i' => ['image:valid'],
        ]);

        $file = __DIR__ . '/fixtures/hack.jpg';

        $this->assertNotValid('i', [
            'i' => $file,
        ], [
            'i' => ['image:valid'],
        ]);

        $this->assertNotValid('i', [
            'i' => [$file],
        ], [
            'i' => ['image:valid'],
        ]);
    }

    public function testSmaller(): void
    {
        $file = __DIR__ . '/fixtures/sample-1.jpg';

        $this->assertValid([
            'i' => $file,
        ], [
            'i' => [
                ['image:smaller', 350, 350],
            ],
        ]);

        $this->assertNotValid('i', [
            'i' => $file,
        ], [
            'i' => [
                ['image:smaller', 150, 150],
            ],
        ]);


        $this->assertNotValid('i', [
            'i' => __DIR__ . '/fixtures/hack.jpg',
        ], [
            'i' => [
                ['image:smaller', 150, 150],
            ],
        ]);
    }

    public function testBigger(): void
    {
        $file = __DIR__ . '/fixtures/sample-1.jpg';

        $this->assertValid([
            'i' => $file,
        ], [
            'i' => [
                ['image:bigger', 150, 140],
            ],
        ]);

        $this->assertNotValid('i', [
            'i' => $file,
        ], [
            'i' => [
                ['image:bigger', 150, 150],
            ],
        ]);

        $this->assertNotValid('i', [
            'i' => __DIR__ . '/fixtures/hack.jpg',
        ], [
            'i' => [
                ['image:bigger', 150, 150],
            ],
        ]);
    }

    #[BeforeTest]
    public function setUp(): void
    {
        parent::setUp();

        $this->files = new Files();
        $this->container->bind(FilesInterface::class, $this->files);
    }
}
