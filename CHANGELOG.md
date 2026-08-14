# Changelog

All notable changes to this project are documented here. Format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/); this project
uses [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [1.0.2] - 2026-08-14

### Changed

- **Breaking:** renamed the package from `w33bvgl/laravel-gtx-translate` to
  `anidzen/laravel-gtx-translate` — update your `composer.json` require line.

## [1.0.1]

### Changed

- Switched to the hidden GTX endpoint (`translate.googleapis.com`) instead
  of scraping the public `translate.google.com` page.
- Expanded the `Language` enum to the full set of Google-supported language
  codes.

### Removed

- **Breaking:** dropped support for Laravel 11 and 12 — only Laravel 13 is
  supported now.

## [1.0.0] - 2026-01-19

### Added

- Initial release: facade and contract-based translator
  (`TranslatorInterface`), typed `TranslationResult` DTO, `Language` enum,
  `gtx:translate` Artisan command, optional anti-bot delay and proxy support.
