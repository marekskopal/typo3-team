# Changelog

All notable changes to this project are documented here. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.1] — 2026-12-13

### Added
- TYPO3 v14 extension metadata in `composer.json`: the description now starts with the extension title (`Team - …`), which TYPO3 v14 shows as the extension title, and `extra.typo3/cms` declares `version` and `Package.providesPackages`, which take over from `ext_emconf.php` (deprecated in TYPO3 v14.2).

### Changed
- CI aligned with typo3-mcp-server: PHPStan runs against each supported PHP version and both TYPO3 13.4 and 14.3, and a new `composer audit` job fails the build on published security advisories; PHPUnit runs as a PHP × TYPO3 matrix with a coverage summary.
- Development dependencies updated (PHPStan ^2.4, PHPUnit ^12.5, phpstan/phpstan-phpunit ^2.1, phpstan/phpstan-strict-rules ^2.1, shipmonk/phpstan-rules ^4.4, slevomat/coding-standard ^8.32, phpstan/extension-installer ^1.4).

### Security
- Minimum TYPO3 version raised from 13.4.24 / 14.3.0 to 13.4.40 / 14.3.12. Older releases are affected by published TYPO3 security advisories (latest batch 2026-11-17, e.g. CVE-2026-125161).

## [1.0.0] — 2026-06-08

Initial release.

### Added
- TYPO3 v13.4 and v14.3 extension `ms_team` providing a Team plugin with `list` and `show` actions.
- Domain model `Member` with first name, last name, position, about (RTE), email, phone, LinkedIn URL, website URL, FAL images (with `getImageMain()` getter), TYPO3 system categories, and a `top` pin flag.
- `MemberRepository` with seven ordering variants (top + sorting, sorting, UID, alphabetical — each with a *top only* counterpart).
- FlexForm-driven plugin settings: `showOnlyTop`, `ordering`, and `templateLayout`.
- Custom `ActionController` that overlays Fluid template paths from `settings.templateLayouts`, paired with an `ItemsProcFunc` hook that populates the layout dropdown from `$GLOBALS['TYPO3_CONF_VARS']` and page TSConfig (`tx_msteam.templateLayouts.`).
- TypoScript Site Set (`Configuration/Sets/MsTeam`) wiring template/partial/layout paths and auto-including `Team.css`.
- Base Fluid templates: `Member/List.html` (responsive card grid, grouped by primary category) and `Member/Show.html` (hero, bio, contact, gallery) with `Member/Item` and `Member/Contact` partials.
- Minimal responsive CSS (`Resources/Public/Css/Team.css`).
- English, Czech and German backend and frontend translations.
- Unit tests for the `Member` domain model.
- Tooling: PHPStan at `level: max` with bleedingEdge + shipmonk rules; PHPCS using the shared `ruleset.xml` (PSR-12 + Slevomat); PHPUnit; GitHub Actions CI matrix (PHPStan on PHP 8.3/8.4, PHPCS on PHP 8.3, tests against TYPO3 13.4 and 14.3).

[Unreleased]: https://github.com/marekskopal/typo3-team/compare/v1.0.1...HEAD
[1.0.1]: https://github.com/marekskopal/typo3-team/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/marekskopal/typo3-team/releases/tag/v1.0.0
