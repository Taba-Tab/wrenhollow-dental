# Wrenhollow Dental Studio

A WordPress landing page for a small, invented dental practice in San Diego that is good with nervous patients. It consists of a custom block theme and a small plugin for appointment requests.

**This is a concept project by TabaTab. The clinic, the people and the prices are invented.**

![The first screen of the website](portfolio/01-cover.png)

## Where to look first

- [`theme.json`](theme/wrenhollow/theme.json): colors, fonts, spacing and layout for the whole site in one file
- [`patterns/`](theme/wrenhollow/patterns): every section of the page, made of normal WordPress blocks
- [`templates/`](theme/wrenhollow/templates): page templates, including a post list with the native Query Loop block
- [`inc/clinic-details.php`](theme/wrenhollow/inc/clinic-details.php): phone, address and hours, stored once and shown everywhere

There is no page builder. The owner edits texts and prices in the WordPress editor:

![Editing a price in the WordPress editor](portfolio/05-editor.png)

## What is inside

| Folder | Content |
| --- | --- |
| `theme/wrenhollow/` | Block theme: `theme.json`, templates, parts, section patterns, CSS, fonts, drawings |
| `plugin/wrenhollow-appointments/` | Appointment form block, private storage, admin screens, email notification |
| `content/` | Demo content and the import script |
| `docs/` | [Guide for the clinic owner](docs/OWNER-GUIDE.md) and the saved Lighthouse result |
| `tests/` | Automated tests in a real browser |
| `scripts/` | Local site, zip files, Lighthouse, screenshots |
| `dist/` | Installable zip files |

## Run it locally

You need [Node.js](https://nodejs.org/) 24.18 or newer. PHP, MySQL and Docker are not needed, because the site runs in [WordPress Playground](https://developer.wordpress.org/playground/).

```
npm install
npm start
```

Open http://127.0.0.1:9400. The admin area is at `/wp-admin/` with the user `admin` and the password `password`. These only exist on your computer. The first start downloads WordPress (about 42 MB) and takes longer.

Your changes are kept in `.site/` and survive a restart. `npm run reset` deletes them and builds the site again from `content/`.

| Command | What it does |
| --- | --- |
| `npm test` | Runs all tests on a separate throwaway site |
| `npm run build` | Creates the zip files in `dist/` |
| `npm run test:zips` | Installs both zip files on a fresh WordPress and checks them |
| `npm run lighthouse` | Measures the running site |
| `npm run screenshots` | Creates the images in `portfolio/` |

For repeated test runs, keep `npm run test:site` open in another window. The tests then start at once.

## Install it on a real WordPress

1. **Appearance > Themes > Add New > Upload Theme**: `dist/wrenhollow.zip`
2. **Plugins > Add New > Upload Plugin**: `dist/wrenhollow-appointments.zip`
3. Create a page and choose the pattern **Landing page (all sections)**. Set it as the homepage under **Settings > Reading**.
4. Enter the details under **Settings > Clinic details** and the email address under **Appointments > Settings**.

Requires WordPress 6.7 and PHP 8.2 or newer. Tested with WordPress 7.2 and PHP 8.3.

## How it works

- **Sections are block patterns.** Once inserted, they are ordinary blocks that can be edited in place.
- **Clinic details are stored once.** Phone, address and hours reach the header, contact section and footer through a block binding (`inc/clinic-details.php`), and the structured data reads the same values.
- **The form posts to its own page.** The server checks the nonce, honeypot, fields and rate limit, saves the request and redirects. JavaScript only adds faster messages.
- **Requests are private.** They are a post type without a public address or REST route, and they need their own capability, which only administrators get.
- **Theme and plugin are independent.** Without the plugin, the page shows the phone number in place of the form.

## License

GPL-2.0-or-later, like WordPress. See [LICENSE](LICENSE) for the text and [CREDITS.md](CREDITS.md) for fonts and drawings.
