![Trust Web Zone Store Actions for WooCommerce](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/banner-772x250.png)

# Trust Web Zone Store Actions for WooCommerce

[![WordPress.org](https://img.shields.io/badge/WordPress.org-approved-21759b?logo=wordpress)](https://wordpress.org/plugins/trust-web-zone-store-actions-for-woocommerce/)
![Version](https://img.shields.io/badge/version-1.1.0-blue)
![WordPress](https://img.shields.io/badge/WordPress-6.2%2B%20(AI%3A%206.9%2B)-21759b)
![WooCommerce](https://img.shields.io/badge/WooCommerce-8.2%2B-96588a)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![License](https://img.shields.io/badge/license-GPLv2%2B-green)

**Safe AI help for WooCommerce. The AI suggests, you approve, and every step is on record.**

Approved and published on the official WordPress.org plugin directory (December 2026).

👉 **Install:** [wordpress.org/plugins/trust-web-zone-store-actions-for-woocommerce](https://wordpress.org/plugins/trust-web-zone-store-actions-for-woocommerce/)
👉 **Try it in your browser (no install):** use *Live Preview* on the WordPress.org page.

---

## What's new in 1.1.0

- Hooks that let an add-on bring its own actions and tabs.
- A **Go Pro** tab that describes the separate Pro add-on. Nothing in this plugin became limited.
- Your choice for an add-on's action is kept while that add-on is switched off.

## Why I built it

Store owners want an AI assistant to help with daily work, but they don't want it changing orders, stock or coupons on its own. This plugin gives an AI assistant a short, safe list of store actions and keeps the owner in charge of every one.

## Features

### AI actions with guardrails
- **Off by default.** Every AI action starts Off, and an action that is Off is hidden from assistants.
- **Ask me first.** Requests wait in an **Approvals** list. Nothing changes until you click Approve.
- **Hard limits.** Cap coupon discount, coupon validity and stock changes. Anything above a limit is refused.
- **Full activity log.** Who asked, what, when, the reason the assistant gave, and the result.
- No refund or delete actions, by design.

Actions available to an assistant: duplicate an order, add shipment tracking, adjust stock (reason required), create a limited percentage coupon, low stock report, sales summary (no customer details).

### Everyday order tools (no AI needed)
- **Duplicate orders**, one at a time or in bulk. Copies are always new pending orders; no payment is copied.
- **Shipment tracking** with carrier links, shown on the customer's order page and in order emails.

## Screenshots

| Overview | Settings | Approvals |
|---|---|---|
| ![Overview](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/screenshot-1.png) | ![Settings](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/screenshot-2.png) | ![Approvals](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/screenshot-3.png) |

| Activity log | Shipment tracking | Bulk duplicate |
|---|---|---|
| ![Activity log](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/screenshot-4.png) | ![Tracking](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/screenshot-5.png) | ![Bulk duplicate](https://ps.w.org/trust-web-zone-store-actions-for-woocommerce/assets/screenshot-6.png) |

## How it connects to AI

Built on the **WordPress Abilities API** (WordPress 6.9) and the **MCP Adapter** plugin, so MCP clients such as Claude can call the store actions. An assistant can only do what its WordPress user is allowed to do, and that user must be able to manage WooCommerce.

## Tech notes
- HPOS (High-Performance Order Storage) compatible, uses WooCommerce order objects throughout.
- Capability checks, nonces and escaping on every admin action; prefixed code (`twzsa`).
- No external calls, no tracking. The activity log stays in your own database with configurable retention.
- Developer filter `twzsa_carriers` to add or change shipment carriers.
- Hooks for add-ons since 1.1.0, such as `twzsa_action_keys`, `twzsa_execute_action` and `twzsa_tabs`.

## Install from source
1. Download this repo as a zip and rename the folder to `trust-web-zone-store-actions-for-woocommerce`.
2. Upload it in **Plugins > Add New > Upload Plugin** and activate (WooCommerce must be active).
3. Open **WooCommerce > TWZ Store Actions**.

See [docs/getting-started.md](docs/getting-started.md) for the full guide.

## Pro add-on
[Store Actions Pro](https://trustwebzone.com/store-actions-pro/) is a separate paid add-on with undo, approval by email, a stock forecast, summary emails and tracking import. Its code is not in this repository.

## Author
**Moniruzzaman Monir** · [Trust Web Zone](https://trustwebzone.com)
Available for WordPress and WooCommerce plugin development.

## License
GPLv2 or later. See the plugin header and `readme.txt`.
