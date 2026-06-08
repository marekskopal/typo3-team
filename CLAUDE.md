# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build & Quality Commands

```bash
# Install dependencies
composer install

# Static analysis (level max)
./vendor/bin/phpstan analyse

# Code style check (PSR-12 + Slevomat)
./vendor/bin/phpcs

# Auto-fix code style
./vendor/bin/phpcbf

# Run tests
./vendor/bin/phpunit
```

## Architecture

This is a TYPO3 CMS extension (`ms_team`) that provides a Team members list content element.

**Namespace:** `MarekSkopal\MsTeam`

### Key Components

- **MemberController** (`Classes/Controller/`) - Extbase controller with `listAction()` (grid) and `showAction(Member $member)` (detail page)
- **Member** (`Classes/Domain/Model/`) - Domain model with first/last name, position, about (RTE), email, phone, LinkedIn/website URLs, FAL images, categories, top flag
- **MemberRepository** (`Classes/Domain/Repository/`) - Ordering variants: by `top + sorting`, by sorting, by uid, alphabetically (last+first name); each has a *top only* variant

### Data Flow

1. `listAction()` loads members based on the FlexForm `showOnlyTop` and `ordering` settings
2. Fluid template renders a CSS grid of cards, grouped by primary category
3. Each card links to `showAction()` which renders the member detail page (bio, contact, gallery)

### Template Structure

- `Layouts/Default.html` — wraps content in `.msteam-wrapper`
- `Templates/Member/List.html` — iterates members, groups by primary category, passes each to partial
- `Templates/Member/Show.html` — member detail page (image, name, position, about, contact, gallery)
- `Partials/Member/Item.html` — single card with image, name, position
- `Partials/Member/Contact.html` — email / phone / LinkedIn / website list

### Configuration

TypoScript Sets (TYPO3 13+) are in `Configuration/Sets/MsTeam/`. The CSS is included automatically via `page.includeCSS`.

## Requirements

- PHP 8.3+
- TYPO3 13.4+ or 14.3+

## Code Style

- Strict types enabled in all files
- **No constructor property promotion in Extbase domain models** — TYPO3 Extbase hydrates models by setting protected properties directly (bypassing the constructor), so properties must be declared classically with default values
- PHPStan level `max` with bleeding edge; `method.internalClass` ignored globally (needed for `getUid()` on Extbase entities)
- PSR-12 with Slevomat Coding Standard
