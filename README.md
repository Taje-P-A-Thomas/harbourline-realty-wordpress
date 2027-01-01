# Harbourline Realty (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/harbourline-realty-wordpress/actions/workflows/ci.yml/badge.svg)

A full WordPress block theme for **Harbourline Realty**, a Kingston estate agency: property search with filters and shareable links, a map view, viewing bookings and a mortgage calculator, with no paid plugins or map services. It is a concept site: the agency, people, listings and prices are fictional, and every page says so.

**Live site:** https://harbourline.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Screenshots

From the live site, January 2027.

| | |
| --- | --- |
| ![Home with the property search](docs/screenshots/home.jpg)<br>Home with the property search | ![Listings with filters and the map](docs/screenshots/listings.jpg)<br>Listings with filters and the map |
| ![Agents page with the check-your-status panel](docs/screenshots/status-check.jpg)<br>Agents page with the check-your-status panel | |

## Features

- Search with filters for buy or rent, area, type, price, bedrooms and features; search runs on the server, so every result has its own address
- A map search with grouped pins, drawn on the site's own island map (the 12 sample listings carry map positions)
- Property pages with a photo gallery, a mortgage calculator, share buttons and a save button
- Viewing bookings that only offer free times inside office hours
- Valuation requests matched to the agent who covers that area
- Labels such as New listing, Price reduced, Under offer, Sold and Let agreed
- Agents, market insights (the blog), spam-protected forms with dashboard inboxes and listing structured data
- A status check: every booking, order or message gets a reference (for example HARB-128) in its thank-you message and email, and visitors enter it with their email under the contact form to see where it stands
- An "at a glance" dashboard widget: for every list, how many are waiting, how many came in this week and in all
- Colours that mean the same thing everywhere: one main action colour for buttons, green for confirmed or done, amber for waiting, grey for closed, and red only for errors (all at WCAG AA contrast)

## Stack

WordPress block theme (full site editing) · PHP 7.4+ · JavaScript (vanilla) · CSS · MySQL · schema.org structured data · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** the whole `harbourline/` block theme (templates, parts, patterns, styles, `theme.json`, scripts and every PHP file in `inc/`), and `mu-plugins/harbourline-enhancements.php` (contrast fixes for section labels and the footer note, and hidden footer social icons).
- **Stock (not in this repo's custom code):** WordPress itself, and `ipsum/`, the WordPress team's Ipsum theme (version 1.0), installed alongside as the shared base theme. Ipsum is not checked by PHPCS.

## Folder layout

```
harbourline/                      the Harbourline Realty block theme
  functions.php              loads the code in inc/
  inc/
    realty.php               loads the agency code below
    realty/                  listings.php, search.php, search-blocks.php, property.php,
                             valuations.php, agents-and-insights.php
    content/demo-listings.php  the twelve sample listings
    core.php                 loads the shared core below
    core/                    shared core (nearly the same in all five showcase themes)
      setup.php              builds the demo site on activation
      settings.php           Business details screen (hours, contact, currency)
      fields.php             custom fields on posts
      blocks.php             dynamic blocks
      inbox.php, forms.php   working forms: dashboard inbox, REST endpoint, spam traps
      status-check.php       references and the visitor status check (POST /wp-json/<prefix>/v1/check)
      dashboard.php          the "at a glance" dashboard widget
      media.php, icons.php, helpers.php, seo.php
    content.php              the demo content built on activation
  templates/, parts/         block templates and template parts
  patterns/                  block patterns (page layouts)
  styles/, theme.json        colours, type and spacing
  assets/                    CSS, JavaScript, fonts and photos
ipsum/                       stock Ipsum theme (shared base, not custom)
mu-plugins/
  harbourline-enhancements.php   site enhancements (loads on its own)
tests/                       PHP tests (php tests/run.php)
phpcs.xml.dist               PHPCS rules
composer.json, composer.lock PHPCS and the WordPress standard
```

## Install

1. Copy `harbourline/` and `ipsum/` into `wp-content/themes/`.
2. Activate **Harbourline Realty** under Appearance > Themes. On activation it builds the whole demo site (pages, menu, sample content and photos).
3. Copy `mu-plugins/harbourline-enhancements.php` into `wp-content/mu-plugins/`; it loads on its own.
4. Change opening hours, contact details and currency under **Business details** in the dashboard.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly (block patterns, which only hold page layout, are left out) and that every file the theme loads by path exists.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
