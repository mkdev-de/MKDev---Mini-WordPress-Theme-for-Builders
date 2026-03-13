# MKDev Mini Theme for Builders

**A minimal empty WordPress theme for visual site builders.**

No styles. No layout. Zero front-end output. Just the WordPress hooks your builder and plugins depend on — so everything works correctly right out of the box.

---

## Why does this theme exist?

Visual builders like Bricks, Breakdance, Builderius, and Oxygen largely bypass the WordPress theme system — but WordPress still requires an active theme. Without the right theme support hooks, common problems arise:

- Featured image meta box missing on posts, pages, and custom post types
- `<title>` tag not rendered (breaks SEO plugins)
- RSS feed links missing from `<head>`
- Gutenberg wide/full-width alignment not working
- Plugin template overrides failing
- Navigation menu locations unavailable

This theme fixes all of that while staying completely invisible on the front end.

---

## Compatible builders

| Builder | Notes |
|---|---|
| **Builderius** | Recommends minimal themes — this is ideal |
| **Bricks Builder** | Works with any standards-compliant theme |
| **Breakdance** | Drop-in replacement for Breakdance Zero Theme |
| **Oxygen 4.9** | Disables the theme front end; hooks still register |
| **Oxygen 6** | Same as above |
| **Gutenberg** | Full block editor support including wide alignment |

---

## Files

| File | Purpose |
|---|---|
| `style.css` | Theme header (required by WordPress) |
| `index.php` | Required fallback template (silent) |
| `functions.php` | All theme support registrations |
| `editor-style.css` | Gutenberg editor stylesheet (empty, ready to customise) |
| `screenshot.jpg` | Theme preview image in WP Appearance screen |

---

## What's registered in `functions.php`

- ✅ `post-thumbnails` — Featured images for all post types
- ✅ `title-tag` — WordPress manages `<title>` automatically
- ✅ `automatic-feed-links` — RSS links in `<head>`
- ✅ `html5` — Clean HTML5 markup for forms, galleries, captions
- ✅ `align-wide` — Gutenberg wide & full-width block alignment
- ✅ `responsive-embeds` — YouTube/Vimeo scale correctly
- ✅ `custom-units` — rem, vw, vh units in the block editor
- ✅ `custom-spacing` — Custom spacing scale in the block editor
- ✅ `custom-logo` — Custom logo support for builders/plugins
- ✅ Navigation menus — `primary`, `footer`, `mobile`
- ✅ `$content_width` — Sane fallback for embed/image sizing

---

## Installation

### From ZIP (manual)
1. Download the latest release ZIP from the [Releases](../../releases) page
2. In WordPress admin go to **Appearance → Themes → Add New → Upload Theme**
3. Upload the ZIP and click **Activate**

### Via Git (developers)
```bash
cd wp-content/themes/
git clone https://github.com/mkdev-de/Easy-Customize-Empty-Oxygen-Builder-WordPressTheme.git mkdev-mini-theme
```
Then activate under **Appearance → Themes**.

---

## GitHub Releases — downloadable ZIP

To make a versioned ZIP available for download directly from GitHub:

1. Push all files to the `main` branch
2. Go to **Releases → Draft a new release**
3. Tag: `v2.0`, Title: `MKDev Mini Theme for Builders v2.0`
4. Attach `mkdev-mini-theme-v2.0.zip` as a release asset
5. Publish — a download button will appear on the releases page

---

## Changelog

### v2.0
- Renamed to **MKDev Mini Theme for Builders**
- Broadened compatibility: Builderius, Bricks, Breakdance, Oxygen 4.9 + 6, Gutenberg
- Added `functions.php` with full modern theme support
- Added featured image support (`post-thumbnails`)
- Added `title-tag`, `automatic-feed-links`, `html5`
- Added Gutenberg `align-wide`, `responsive-embeds`, `custom-units`, `custom-spacing`
- Added `custom-logo` support
- Added primary, footer, and mobile navigation menus
- Added `editor-style.css`
- Added `screenshot.jpg` theme preview
- Updated `style.css` header with required modern fields

### v1.0
- Initial release

---

## License

GNU General Public License v2 or later
http://www.gnu.org/licenses/gpl-2.0.html

## Author

**Martin Karpowski** — [mkdev.de](https://www.mkdev.de)
