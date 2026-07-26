# Gaming Marketplace for WordPress

The former standalone Next.js backend has been replaced with a **native WordPress theme and plugin**. WordPress is now the only CMS and administration backend: administrators sign in through `wp-login.php`, customers use WordPress user accounts, and all content is managed in `wp-admin`.

## Components

- **`gaming-marketplace` theme** – responsive storefront, product and news templates, WordPress menus, media, pages, theme styles, and optional WooCommerce cart links.
- **`gaming-marketplace-core` plugin** – products, news, support tickets, offer fields, Marketplace dashboard/settings, WordPress capabilities, and authenticated REST routes.
- **Unpacked, reviewable source files** under `wp-content/`; no binary release archives are committed.

There is deliberately no local admin login, admin route, password database, or separate Node backend. Authentication uses WordPress cookies/nonces and WordPress roles/capabilities. Theme and plugin installation remain the standard WordPress functions under **Appearance → Themes → Add New → Upload Theme** and **Plugins → Add New → Upload Plugin**.

## Installation

1. Use a WordPress 6.4+ installation running PHP 8.1+.
2. Copy `wp-content/plugins/gaming-marketplace-core/` to the server’s `wp-content/plugins/` directory and activate it in **Plugins**.
3. Copy `wp-content/themes/gaming-marketplace/` to the server’s `wp-content/themes/` directory and activate it in **Appearance → Themes**.
4. If the WordPress dashboard upload function specifically requires ZIP files, create them locally with `./scripts/build-packages.sh`; generated archives are intentionally not committed because the review system does not support binary files.
5. Go to **Settings → Permalinks** and save once if existing rewrite rules were cached.
6. Configure navigation under **Appearance → Menus**, then add products/news under **Marketplace**.
7. Set **Settings → General → Membership** if visitors should be allowed to create WordPress accounts.

All theme and plugin implementation files are already unpacked in this repository. Do not upload the repository itself as a WordPress theme.

## WordPress integration

### Authentication

- Storefront sign-in sends users to WordPress's login screen and returns them to the storefront.
- Signed-in users are sent to their WordPress profile.
- `/wp-json/gaming-marketplace/v1/session` exposes only the current WordPress session. It never accepts passwords.
- Ticket endpoints require an authenticated WordPress cookie and REST nonce. Editors/administrators can see all tickets; customers only see their own.

### Content and commerce

Products and news are public WordPress post types and work in the block editor and REST API. Product price, platform, featured state, and an optional WooCommerce product ID are edited in the native sidebar panel. When WooCommerce is active and an ID is connected, the product page displays an add-to-cart action; checkout, orders, payments, taxes, and downloads remain WooCommerce's responsibility.

### REST examples

Browser-side requests from a WordPress-rendered page should send the WordPress REST nonce in `X-WP-Nonce`:

```js
await fetch('/wp-json/gaming-marketplace/v1/tickets', {
  method: 'POST',
  credentials: 'same-origin',
  headers: {
    'Content-Type': 'application/json',
    'X-WP-Nonce': window.wpApiSettings.nonce,
  },
  body: JSON.stringify({ title: 'Order question', message: 'Please help.' }),
});
```

## Development checks

```bash
find wp-content -name '*.php' -print0 | xargs -0 -n1 php -l
./scripts/build-packages.sh
test -f dist/gaming-marketplace-theme.zip
test -f dist/gaming-marketplace-core.zip
```
