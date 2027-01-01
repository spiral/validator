# Changelog

## [1.9.0](https://github.com/spiral/validator/compare/1.8.0...1.9.0) (2027-01-01)


### Features

* migrate tests to Testo, require PHP 8.2 ([#50](https://github.com/spiral/validator/issues/50)) ([2023016](https://github.com/spiral/validator/commit/2023016c32406a69a2f76f5deae4abe7a4240993))


### Bug Fixes

* validate rules whose arguments json_encode() cannot encode ([#47](https://github.com/spiral/validator/issues/47)) ([787c2c9](https://github.com/spiral/validator/commit/787c2c9985ae4face5a38ecf27ae8ac2a92deda8))


### Documentation

* restructure README and refresh badges ([#44](https://github.com/spiral/validator/issues/44)) ([2b50525](https://github.com/spiral/validator/commit/2b505254d17d3fa5821b0006bf84a7efb41eadd1))


### Code Refactoring

* compare json_encode() strictly in RuleParser::getID ([#49](https://github.com/spiral/validator/issues/49)) ([598e6dd](https://github.com/spiral/validator/commit/598e6dd4cc1c8add48df0b2b118f86ba23f3287b))
* run Psalm 7.60 from vendor-bin and fix its new issues ([#43](https://github.com/spiral/validator/issues/43)) ([32fddfd](https://github.com/spiral/validator/commit/32fddfd42e8877ba6f7f8a84f1fc067bcb34dcba))

## [1.8.0](https://github.com/spiral/validator/compare/1.7.0...1.8.0) (2026-08-14)


### Features

* Add uppercase and lowercase string checks ([#27](https://github.com/spiral/validator/issues/27)) ([4bdaefa](https://github.com/spiral/validator/commit/4bdaefa1a9d5cad3d6b2c3071b7b8b21f12c3467))


### Documentation

* update codecov badge to the 1.x branch ([427eb5e](https://github.com/spiral/validator/commit/427eb5eb4f6d63a315bc4bc7e57b4e76b657c9b2))
