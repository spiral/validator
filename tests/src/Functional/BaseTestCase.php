<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Functional;

use Spiral\Attributes\Factory;
use Spiral\Attributes\ReaderInterface;
use Spiral\Boot\Environment;
use Spiral\Boot\EnvironmentInterface;
use Spiral\Core\Container;
use Spiral\Core\ContainerScope;
use Spiral\Testing\TestableKernelInterface;
use Spiral\Testing\TestApp;
use Spiral\Validation\Bootloader\ValidationBootloader;
use Spiral\Validator\App\Bootloader\FiltersBootloader;
use Spiral\Validator\Bootloader\ValidatorBootloader;
use Testo\Assert;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;

abstract class BaseTestCase
{
    private ?TestableKernelInterface $app = null;

    public function rootDirectory(): string
    {
        return \dirname(__DIR__ . '/../../app');
    }

    public function defineBootloaders(): array
    {
        return [
            FiltersBootloader::class,
            ValidationBootloader::class,
            ValidatorBootloader::class,
        ];
    }

    public function getApp(): TestableKernelInterface
    {
        return $this->app ?? throw new \LogicException('Application is not initialized.');
    }

    public function getContainer(): Container
    {
        return $this->getApp()->getContainer();
    }

    /**
     * @param class-string $class
     */
    public function assertBootloaderRegistered(string $class): void
    {
        Assert::array($this->getApp()->getRegisteredBootloaders())
            ->contains($class, \sprintf('Bootloader [%s] was not boot.', $class));
    }

    /**
     * @param class-string $class
     */
    public function assertContainerBoundAsSingleton(string $alias, string $class): void
    {
        Assert::true(
            $this->getContainer()->has($alias),
            \sprintf('Container does not contain entry with name [%s].', $alias),
        );

        $realObject = $this->getContainer()->get($alias);

        Assert::instanceOf(
            $realObject,
            $class,
            \sprintf(
                'Container [%s] was found, but binding [%s] does not match [%s].',
                $alias,
                $class,
                $realObject::class,
            ),
        );
        Assert::same(
            $this->getContainer()->get($alias),
            $realObject,
            \sprintf('Container [%s] is bound, but it contains not a singleton.', $alias),
        );
    }

    #[BeforeTest]
    protected function setUp(): void
    {
        $environment = new Environment([]);

        $app = TestApp::create(
            directories: [
                'root' => $this->rootDirectory(),
                'app' => $this->rootDirectory() . '/app',
                'runtime' => $this->rootDirectory() . '/runtime',
                'cache' => $this->rootDirectory() . '/runtime/cache',
            ],
            handleErrors: false,
            container: new Container(),
        )->withBootloaders($this->defineBootloaders());

        $app->getContainer()->removeBinding(EnvironmentInterface::class);
        $app->getContainer()->bindSingleton(EnvironmentInterface::class, $environment);
        $app->run($environment);

        $this->app = $app;

        (new \ReflectionClass(ContainerScope::class))
            ->setStaticPropertyValue('container', $app->getContainer());

        $this->getContainer()->bind(ReaderInterface::class, static fn(Factory $factory) => $factory->create());
    }

    #[AfterTest]
    protected function tearDown(): void
    {
        (new \ReflectionClass(ContainerScope::class))
            ->setStaticPropertyValue('container', null);
        $this->app = null;
    }
}
