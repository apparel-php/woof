# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.1] - 2025-05-15

### Added
- Added `VariantContainer::getContent()` and `VariantContainer::sendOutput()` methods.
- Added `getSize()` and `sendOutput()` methods to `DataStorage` and `FileHandler`.

### Changed
- Removed the `$content` property from the `Variant` class and introduced `VariantBody`.
- Updated `Operator::build()` to use the view cache for non-200 HTTP statuses without content negotiation.

## [1.1.0] - 2024-04-24

### Added
- Added `getModifiedTime`, `setModifiedTime`, `getFiles`, and `remove` methods to `FileHandler`.
- Added `getModifiedTime`, `setModifiedTime`, `getKeys`, and `remove` methods to `DataStorage`.
- Implemented robust localization (multi-language) support and content negotiation mechanisms (`Locale`, `LocalizedResources`).
- Introduced View caching mechanism (`VariantStorage`), which includes automatically fetching data from the cache or generating a `304 Not Modified` response with ETag evaluation.

### Changed
- Refactored `StandardSessionStorageFactory` to use `DataSessionContainer` by default instead of `FileSessionContainer`.

## [1.0.0] - 2019-12-05

### Added
- Initial release of the Woof framework core.
- Immutable HTTP Request and Response handling components.
