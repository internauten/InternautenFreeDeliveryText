<!-- Documents the release history and notable module changes for maintainers and merchants. -->
<!-- Copyright (c) 2026 die.internauten.ch GmbH -->
<!-- License: MIT -->

# Changelog

All notable changes to this project are documented in this file.

## [1.3.1] - 2026-12-02

### Fixed

- The truck icon is now an inline SVG instead of a Material Icons font glyph, so it is shown in themes that do not load Material Icons (e.g. Warehouse).

## [1.3.0] - 2026-12-02

### Removed

- The "Carriers by default group only" option and its hook `actionFilterDeliveryOptionList`. Carrier availability follows the PrestaShop core again (all groups of the customer). The upgrade removes the hook registration and the configuration value.

## [1.2.1] - 2026-12-02

### Added

- Back office translations for German (`de`), English (`en`), French (`fr`) and Italian (`it`).
- Default message texts for French and Italian on installation.

## [1.2.0] - 2026-12-02

### Added

- Option "Carriers by default group only": only carriers assigned to the customer's default group are offered (hook `actionFilterDeliveryOptionList`). The missing-amount calculation uses the same rule.

## [1.1.0] - 2026-12-02

### Added

- Second display position between the cart totals and the voucher field (custom hook `displayInternautenFreeDeliveryText`, called by the child theme). Position is configurable: both, totals only, footer only.

## [1.0.1] - 2026-12-02

### Fixed

- The text is refreshed after AJAX cart updates (quantity change, product removal).

## [1.0.0] - 2026-12-02

### Added

- Message in the shopping cart with the amount still missing for free delivery.
- Takes the global setting "Free shipping starts at" and carrier specific price ranges into account.
- Per-language text with `{amount}` placeholder, enable/disable switch.
