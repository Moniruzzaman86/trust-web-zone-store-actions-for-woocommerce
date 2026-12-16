# Trust Web Zone Store Actions: getting started

Safe AI help for WooCommerce. The AI suggests, you approve, and every step is on record. You also get duplicate orders and shipment tracking, which work with no AI at all.

## 1. Install (2 minutes)

1. Make sure WooCommerce is installed and active.
2. In your WordPress admin go to **Plugins > Add New**.
3. Search for **Trust Web Zone Store Actions** and click **Install Now**, then **Activate**.
4. Open **WooCommerce > TWZ Store Actions**.

Nothing AI-related is switched on yet. Your store works exactly as before.

## 2. Use the order tools (no AI needed)

**Duplicate one order**
1. Open any order in **WooCommerce > Orders**.
2. Click **Duplicate this order**.
3. A new **Pending payment** order opens. Nothing is marked as paid and no payment is copied.

**Duplicate many orders**
1. In **WooCommerce > Orders**, tick the orders you want.
2. Choose **Duplicate orders** from **Bulk actions** and click **Apply**.

**Add shipment tracking**
1. Open the order. Find the **Shipment tracking** box on the right.
2. Type the **Carrier** (for example DHL, UPS, Steadfast) and the **Tracking number**.
3. Click **Update**.
4. The customer now sees the carrier, number and a **Track** link on their order page and in order emails. For a carrier the plugin doesn't know, paste your own link in **Tracking link (optional)**.

To remove a shipment, tick it in the box and click **Update**.

## 3. Let an AI assistant help (optional)

You need WordPress 6.9 or newer.

1. Install and activate the free **MCP Adapter** plugin.
2. Create (or pick) a user with the **Shop manager** role. The AI can only do what this user can do.
3. In **Users > Profile** for that user, create an **Application password**. Copy it.
4. Connect your AI assistant (for example Claude) to your site through the MCP Adapter, using that user and application password. Follow the MCP Adapter documentation for your assistant.
5. In **WooCommerce > TWZ Store Actions > Settings**, choose a mode for each action:
   - **Off**: the assistant can't see or use it.
   - **Ask me**: the request waits in **Approvals** until you approve it. **Start here.**
   - **Run now**: the assistant does it straight away (it is still logged).
6. Under **Limits**, set the largest coupon discount, the longest coupon validity, and the largest stock change. Requests above a limit are refused.
7. Click **Save changes**.

Good first setup: everything on **Ask me**, except **Low stock report** and **Sales summary** (read only) on **Run now**.

## 4. Your daily routine

- Check the **Overview** tab. It shows actions in the last 7 days, what is waiting for you, and anything refused or failed.
- Open **Approvals**. Read the action, the details and the reason the assistant gave, then click **Approve** or **Reject**.
- Use **Activity log** whenever you want to see who did what, when and why.

## Example things to ask your assistant

- "Which products are low on stock?"
- "How did sales go in the last 7 days?"
- "Add DHL tracking 1234567890 to order 1045."
- "James wants to reorder order 1032. Duplicate it."
- "Make a 10% coupon for james@example.com, valid 14 days, because his last delivery was late."
- "We received 50 more T-shirts. Add 50 to the stock."

With **Ask me** on, each change shows up in Approvals first.

## FAQ

**Can the AI refund or delete anything?** No. There are no refund or delete actions.

**Does it send my data anywhere?** No. The plugin contacts no outside service. The log stays in your own database and is cleaned up after the number of days you choose (default 90).

**What if I delete the plugin?** Settings and the log are kept unless you tick "Delete settings and the activity log when the plugin is deleted" first. Tracking on orders stays either way.

## Try it without touching your store

Open the plugin page on WordPress.org and click **Live Preview** (once enabled), or open WordPress Playground with the blueprint in `svn-assets/blueprints/blueprint.json`. It builds a throwaway demo store with sample orders and AI requests waiting for approval.
