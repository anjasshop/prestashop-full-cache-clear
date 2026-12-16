# Full Cache Clear for PrestaShop 9

Free back-office module: **one button that really clears the cache**.

The PrestaShop "Clear cache" button (Advanced Parameters → Performance) does not touch
**APCu** or **OPcache**. If your shop uses APCu as caching system, changed data (prices,
image types, translations, direct SQL changes) can keep showing old values until PHP is
restarted. Clearing APCu from the command line does not help either: the CLI has its own APCu.

This module clears everything from inside the web server's own PHP process:

- Smarty templates and template cache
- Combined theme CSS/JS (CCC)
- PrestaShop object cache (only if caching is switched on)
- APCu
- OPcache

![Full Cache Clear configuration page after clearing](screenshot.png)

The Symfony container cache (`var/cache`) is deliberately **not** deleted – removing it
while customers are browsing can cause errors.

## Installation
1. Download `fullcacheclear.zip` from [Releases](../../releases)
2. Back office → Modules → Upload a module
3. Modules → Full Cache Clear → Configure → "Clear everything now"

## Compatibility
PrestaShop **9.x**, PHP 8.1+. Back office only: no overrides, no database tables.

## Support
Free and provided as is. Bug reports are welcome as GitHub issues;
no individual support or customisation.

---

## Deutsch
Kostenloses Backoffice-Modul für PrestaShop 9: Ein Knopf, der neben Smarty und Theme-CSS/JS
auch **APCu** und **OPcache** leert – das macht der normale „Cache leeren“-Knopf nicht.

---

Made by [anjasshop.ch](https://www.anjasshop.ch) – Traumfänger, Wandtücher und Geschenke aus der Schweiz.

License: MIT
