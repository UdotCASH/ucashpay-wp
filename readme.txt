=== U.CASH Pay ===
Contributors: UdotCASH
Tags: crypto, bitcoin, payments, donation, ethereum, non-custodial, usdt
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.2
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accept crypto + cards with U.CASH Pay. Add a Pay/Donate button via shortcode or block, and receive verified settlement webhooks. Non-custodial.

== Description ==

U.CASH Pay lets any WordPress site accept cryptocurrency (BTC, ETH, USDT, USDC, UCASH, and more) and fiat cards (via your own Stripe) with one button. Non-custodial: payments settle straight to wallet addresses you control.

* Shortcode: `[ucashpay amount="10" currency="USD" title="Donate" button="Donate now"]`
* Gutenberg block: "U.CASH Pay Button".
* Verified webhooks: a REST endpoint validates the HMAC signature and fires `ucashpay_payment_received`.

== Installation ==

1. Upload the `ucashpay` folder to `/wp-content/plugins/` and activate, or install the zip via Plugins > Add New > Upload.
2. Go to Settings > U.CASH Pay and paste your Store Cloud Token (from pay.u.cash Account > Stores).
3. Add the shortcode or the U.CASH Pay Button block where you want a pay/donate button.

== Set up your pay.u.cash account ==

1. Sign up at pay.u.cash (email + password), then click the verification link in the email.
2. Set your receive addresses under Settings > Addresses (a wallet per coin, or ENS/Unstoppable/FIO names).
3. Create a store at Account > Stores > + Add Store.
4. Copy the Store Cloud Token into Settings > U.CASH Pay (and the Store Webhook Secret if you use webhooks). Use the store token, not the account-wide one.
5. (Optional) Paste the Webhook URL shown on the settings page into the store's Webhook URL field in pay.u.cash, then Test Webhook.

== Frequently Asked Questions ==

= Does U.CASH hold my funds? =
No. U.CASH Pay is non-custodial. Crypto settles directly to your wallet; cards run through your own Stripe.

= Do I need WooCommerce? =
No. This plugin works on any WordPress site. For WooCommerce stores, use the dedicated WooCommerce gateway.

== Changelog ==

= 0.1.0 =
* Initial release. Shortcode, Gutenberg block, settings, and verified webhook endpoint.
