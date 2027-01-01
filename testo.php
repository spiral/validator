<?php

declare(strict_types=1);

use Testo\Application\Config\ApplicationConfig;
use Testo\Application\Config\SuiteConfig;
use Testo\Bridge\Mockery\MockeryPlugin;

\ini_set('display_errors', 'On');
\ini_set('error_reporting', '-1');
\ini_set('memory_limit', '-1');

return new ApplicationConfig(
    src: ['src'],
    suites: [
        new SuiteConfig(
            name: 'Unit',
            location: ['tests/src/Unit'],
        ),
        new SuiteConfig(
            name: 'Functional',
            location: ['tests/src/Functional'],
        ),
    ],
    plugins: [new MockeryPlugin()],
);
