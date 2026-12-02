<!-- Explains module usage, installation and theme integration for Internauten Free Delivery Text. -->
<!-- Copyright (c) 2026 die.internauten.ch GmbH -->
<!-- License: MIT -->

# PrestaShop Internauten Free Delivery Text Module

[![Sponsor](https://img.shields.io/badge/Sponsor-GitHub-ea4aaa?logo=githubsponsors&style=for-the-badge)](https://github.com/sponsors/internauten)
[![Stars](https://img.shields.io/github/stars/internauten/InternautenFreeDeliveryText?style=for-the-badge)](https://github.com/internauten/InternautenFreeDeliveryText/stargazers)
[![Release](https://img.shields.io/github/v/release/internauten/InternautenFreeDeliveryText?style=for-the-badge)](https://github.com/internauten/InternautenFreeDeliveryText/releases)
[![License](https://img.shields.io/github/license/internauten/InternautenFreeDeliveryText?style=for-the-badge)](LICENSE)

A PrestaShop module that shows a message in the shopping cart with the amount still missing for free delivery, for example:

> Add **CHF 23.50** more to get free delivery!

## Features

- Shows the missing amount in the shopping cart, updated live when quantities change or products are removed
- Considers both the global setting "Free shipping starts at" and carrier specific price ranges (see [How it works](#how-it-works))
- Per-language text with an `{amount}` placeholder (default texts in German, English, French and Italian)
- Back office translated into German (`de`), English (`en`), French (`fr`) and Italian (`it`)
- Configurable position: below the product list, between the totals and the voucher field, or both
- Optional: offer only carriers of the customer's **default group**
- Tested with PrestaShop 9.1.4 and the `warehouse` theme (child theme `warehousechild`)

## Installation

1. Copy the `internautenfreedeliverytext` folder to `modules/` of your PrestaShop installation.
2. Back Office → Modules → Module Manager → "Internauten Free Delivery Text" → Install.
3. Configure the module (Configure button).
4. Optional, for the position between totals and voucher field: add the theme hook, see [Theme integration](#theme-integration).

## Configuration

| Setting | Description |
|---|---|
| Enabled | Switches the message on or off |
| Carriers by default group only | Offers only carriers assigned to the customer's default group (default: on) |
| Position | Both, between totals and voucher field, or below the product list |
| Text | Message per language. `{amount}` is replaced by the missing amount |

## How it works

The module calculates the cart total at which delivery becomes free and shows the difference. The threshold is the **lowest** value of:

1. The shop setting *Shipping → Preferences → Free shipping starts at* (`PS_SHIPPING_FREE_PRICE`), converted to the cart currency.
2. Carrier specific price ranges in the delivery zone of the cart: a range with delivery price 0, or any range of a carrier flagged "free" (the range then limits when the carrier is offered). Only carriers that are active, belong to the shop and the customer group, are price based, and are allowed for all products in the cart count. Carriers without price ranges (e.g. pick-up) and weight based carriers are ignored.

Nothing is shown if the cart is empty or virtual, a cart rule with free shipping is active, no threshold exists, or the threshold is already reached.

Like the PrestaShop core, totals are compared **including tax**. For customer groups that see prices without tax, the missing amount is converted to the net display.

### Default group restriction

PrestaShop offers the carriers of **all** groups a customer belongs to. With the option enabled, the module filters the delivery options (hook `actionFilterDeliveryOptionList`) so that only carriers assigned to the customer's **default group** remain. This applies to the display, the stored selection and order validation, because all use `Cart::getDeliveryOptionList()`. Guests and visitors without an account are not affected.

If a default group has no matching carrier, the customer sees no shipping method at all.

## Theme integration

The footer position works with every theme that calls `displayShoppingCartFooter` (a small script refreshes it after AJAX cart updates).

For the position between totals and voucher field, add this hook to the theme template `checkout/_partials/cart-detailed-totals.tpl` between the totals and the voucher block (the partial is re-rendered by PrestaShop on cart changes, so no script is needed):

```smarty
  {block name='cart_summary_totals'}
    {include file='checkout/_partials/cart-summary-totals.tpl' cart=$cart}
  {/block}
    <hr>
  {hook h='displayInternautenFreeDeliveryText'}
  {block name='cart_voucher'}
    {include file='checkout/_partials/cart-voucher.tpl'}
  {/block}
```

The module renders its own `<hr>` after the message and nothing at all if there is no message.

## Notes

- Carriers must use the out-of-range behavior **"Disable carrier"** if a price range should hide the carrier outside of it (`range_behavior = 1` in PrestaShop 9). With "Apply the cost of the highest defined range" the carrier is always offered.
- After updating the module version, run the module upgrade (Module Manager or `bin/console prestashop:module upgrade internautenfreedeliverytext`) so new hooks and settings are registered.

## Release via GitHub Actions

For a fast step-by-step release routine, use [RELEASE_CHECKLIST.md](RELEASE_CHECKLIST.md).

How to create a new release that builds the ZIP and attaches it to the GitHub Release:

1. Ensure `CHANGELOG.md` contains a section for the tag, for example:

   ```md
   ## v1.2.3

   - Short description of the changes.
   ```

2. Commit your changes and push them to `main`.

3. Create a tag and push it to GitHub:

   ```bash
   git tag v1.2.3
   git push origin v1.2.3
   ```

4. GitHub Actions runs the workflow, creates `internautenfreedeliverytext.zip`, and attaches it to the release.

Notes:

- The release text is taken from the matching section in `CHANGELOG.md`.
- If no section is present, commit messages are used as release notes automatically.

## Version History and Upgrades

For each new release, keep these two artifacts in sync:

1. Update the module version in `internautenfreedeliverytext/internautenfreedeliverytext.php`.
2. Add a new section in `CHANGELOG.md` using this format:

   ```md
   ## [1.0.9] - 2026-09-23

   ### Added

   - ...

   ### Changed

   - ...

   ### Fixed

   - ...
   ```

If an update changes configuration, schema, or stored values, also create an upgrade script in `internautenfreedeliverytext/upgrade/` named `upgrade-X.Y.Z.php` with the function `upgrade_module_X_Y_Z(...)`.

### Create and push tag from module version

You can create and push a release tag directly from the version in `internautenfreedeliverytext/internautenfreedeliverytext.php` (`$this->version`) with:

```bash
./scripts/tag-from-module-version.sh
```

On Windows (PowerShell), use one of the following commands:

```powershell
./scripts/tag-from-module-version.ps1
# or
bash ./scripts/tag-from-module-version.sh
```

The script reads the module version, creates an annotated tag in the format `v<version>`, and pushes it to `origin`.

Use a dry-run to preview the tag command without creating or pushing anything:

```bash
./scripts/tag-from-module-version.sh --dry-run
```

```powershell
./scripts/tag-from-module-version.ps1 -DryRun
```

## Get Module and install it

1. git clone your fork of this repo
   ```bash
   cd ~
   git clone https://github.com/yourgithub/InternautenFreeDeliveryText.git
   ```
2. set owner, group and rights
   ```bash
   sudo chown -R www-data:www-data ~/InternautenFreeDeliveryText/internautenfreedeliverytext
   ```
3. Create symlink and set group:owner
   ```bash
   sudo ln -s ~/InternautenFreeDeliveryText/internautenfreedeliverytext /var/www/prestashop/modules/internautenfreedeliverytext
   sudo chown -h www-data:www-data ~/InternautenFreeDeliveryText/internautenfreedeliverytext
   sudo chown -h www-data:www-data /var/www/prestashop/modules/internautenfreedeliverytext
   ```
4. Activate and configure Module in Prestashop  
   In Prestashop backend go to Module Manager / not installed Modules and install the module.

## License

This project is licensed under the MIT License. See details [`LICENSE`](LICENSE).

Copyright (c) 2026 die.internauten.ch GmbH
