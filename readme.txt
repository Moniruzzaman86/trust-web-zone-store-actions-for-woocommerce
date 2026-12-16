=== Trust Web Zone Store Actions for WooCommerce ===
Contributors: moniruzzaman191086
Tags: woocommerce, ai, mcp, duplicate order, order tracking
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Duplicate orders, add shipment tracking, and let AI assistants run guarded store actions with limits, an approval queue and an activity log.

== Description ==

Trust Web Zone Store Actions for WooCommerce gives store owners two things, with one dashboard under WooCommerce > TWZ Store Actions.

**1. Everyday order tools, no AI needed**

* Duplicate an order from the order screen, or duplicate several orders at once from the order list. The copy is always a new pending order. It keeps the payment method label, but no payment transaction is copied and the order is not marked as paid.
* Add a carrier and tracking number to any order. Customers see it on their order page and in their order emails.
* For a known carrier the link to that carrier's tracking page is worked out from the number, so the customer can tap it instead of copying the number somewhere. You can paste your own link instead at any time.

**2. Guarded actions for AI assistants**

WordPress 6.9 added the Abilities API, and the MCP Adapter plugin lets AI assistants such as Claude use those abilities. Trust Web Zone Store Actions adds a small set of store actions to that system, with controls that you set:

* Duplicate an order
* Add shipment tracking to an order
* Adjust product stock (a reason is required)
* Create a limited percentage coupon
* Low stock report (read only)
* Sales summary (read only, no customer details)

**How it keeps you in control**

* Every AI action starts switched off. Actions that are off are not shown to assistants at all.
* Each action can be set to run straight away, or to wait for your approval. Waiting requests appear in WooCommerce > TWZ Store Actions > Approvals, and nothing changes until you approve.
* Limits you choose: largest coupon discount, longest coupon validity, largest stock change.
* Assistants can only do what the WordPress user they sign in as is allowed to do. The user must be able to manage WooCommerce.
* Every request is saved in an activity log with who, what, when and the reason the assistant gave.
* The Overview tab shows what happened in the last 7 days and what is waiting for you.

The AI actions need WordPress 6.9 or newer and an MCP-capable client connected through the MCP Adapter plugin. The order tools work on older versions too.

**Privacy**

This plugin does not contact any outside service and does not collect data about visitors. The activity log is stored in your own database. It holds order and product IDs, the reason given, the details of the request (for example a customer email when a coupon is limited to one customer), and the result of each action. Log entries are deleted after the number of days you choose (default 90).

== Installation ==

1. Install and activate WooCommerce.
2. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen, and activate it.
3. Go to WooCommerce > TWZ Store Actions.
4. To let an AI assistant connect, install the MCP Adapter plugin, create an application password for a shop manager user, and switch on only the actions you want.

== Frequently Asked Questions ==

= Does it work without AI? =

Yes. Duplicate order and shipment tracking work on their own.

= Which AI assistants work with it? =

Any client that can talk to the WordPress MCP Adapter. Check the MCP Adapter documentation for setup.

= Can an assistant refund an order or delete something? =

No. This version has no refund or delete actions.

= Is it compatible with High-Performance Order Storage? =

Yes. The plugin declares compatibility and uses WooCommerce order objects.

= My carrier is not in the list. =

Type the carrier name anyway. The name is saved and shown to the customer; only the automatic link needs a carrier the plugin knows. You can paste the tracking link yourself in the "Tracking link (optional)" field, and that link is always used as you entered it.

Developers can add carriers, change a tracking page or remove one with the `twzsa_carriers` filter. It takes an array of carrier name to link template, where `{number}` stands for the tracking number. An empty template means the carrier is offered as a name only, with no automatic link.

= What happens if I delete the plugin? =

Your settings and the activity log are kept unless you tick "Delete settings and the activity log when the plugin is deleted" before deleting. Shipment tracking saved on orders, and the note that links a duplicate to its original, stay on the orders either way.

== Changelog ==

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.0 =
First release.
