<p align="center">
    <a href="https://spiral.dev"><img alt="Spiral Framework" src="https://user-images.githubusercontent.com/773481/228578125-8e0ad713-905f-4450-a473-5839bd650472.png" style="width: 6in; display: block"></a>
</p>

<p align="center">Array-based validation DSL for Spiral Framework</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://spiral.dev/docs/validation-spiral)
[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=githubsponsors&logoColor=white&color=%23EA4AAA)](https://github.com/sponsors/spiral)

[![Psalm Level](https://shepherd.dev/github/spiral/validator/level.svg)](https://shepherd.dev/github/spiral/validator)
[![Type Coverage](https://shepherd.dev/github/spiral/validator/coverage.svg)](https://shepherd.dev/github/spiral/validator)

</div>

<br />

This package provides an array-based DSL to build complex validation chains: nested validation, checkers
(strings, numbers, dates, files, images, addresses and more) and conditional rules.

## Get Started

### Installation

```bash
composer require spiral/validator
```

[![PHP](https://img.shields.io/packagist/php-v/spiral/validator.svg?style=flat-square&logo=php)](https://packagist.org/packages/spiral/validator)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/spiral/validator.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/spiral/validator)
[![License](https://img.shields.io/packagist/l/spiral/validator.svg?style=flat-square)](LICENSE)
[![Total Downloads](https://img.shields.io/packagist/dt/spiral/validator.svg?style=flat-square)](https://packagist.org/packages/spiral/validator/stats)

Then add `Spiral\Validator\Bootloader\ValidatorBootloader` to the bootloaders of your application. Rules, checkers
and conditions are described in the [documentation](https://spiral.dev/docs/validation-spiral).
