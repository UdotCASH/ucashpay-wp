<?php
/**
 * Plugin Name: U.CASH Pay
 * Plugin URI: https://pay.u.cash
 * Description: Accept crypto + cards with U.CASH Pay. Add a Pay/Donate button via shortcode or block, and receive verified settlement webhooks. Non-custodial.
 * Version: 0.1.0
 * Author: UdotCASH
 * Author URI: https://u.cash
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ucashpay
 */

if (!defined('ABSPATH')) {
	exit;
}

define('UCASHPAY_VERSION', '0.1.0');
require_once __DIR__ . '/includes/ucashpay-integration.php';

/* ---------------- Settings ---------------- */

add_action('admin_menu', function () {
	add_options_page('U.CASH Pay', 'U.CASH Pay', 'manage_options', 'ucashpay', 'ucashpay_settings_page');
});

add_action('admin_init', function () {
	register_setting('ucashpay_options', 'ucashpay_cloud_token', ['type' => 'string', 'sanitize_callback' => 'sanitize_text_field']);
	register_setting('ucashpay_options', 'ucashpay_webhook_secret', ['type' => 'string', 'sanitize_callback' => 'sanitize_text_field']);
	register_setting('ucashpay_options', 'ucashpay_base_url', ['type' => 'string', 'sanitize_callback' => 'esc_url_raw', 'default' => 'https://pay.u.cash']);
});

function ucashpay_settings_page() {
	$webhook_url = rest_url('ucashpay/v1/webhook');
	?>
	<div class="wrap">
		<h1>U.CASH Pay</h1>
		<form method="post" action="options.php">
			<?php settings_fields('ucashpay_options'); ?>
			<table class="form-table">
				<tr>
					<th scope="row">Store Cloud Token</th>
					<td><input type="text" name="ucashpay_cloud_token" value="<?php echo esc_attr(get_option('ucashpay_cloud_token')); ?>" class="regular-text" />
						<p class="description">Publishable store token from pay.u.cash Account &rarr; Stores (use the store token).</p></td>
				</tr>
				<tr>
					<th scope="row">Store Webhook Secret</th>
					<td><input type="text" name="ucashpay_webhook_secret" value="<?php echo esc_attr(get_option('ucashpay_webhook_secret')); ?>" class="regular-text" />
						<p class="description">Only needed if you verify webhooks.</p></td>
				</tr>
				<tr>
					<th scope="row">Base URL</th>
					<td><input type="url" name="ucashpay_base_url" value="<?php echo esc_attr(get_option('ucashpay_base_url', 'https://pay.u.cash')); ?>" class="regular-text" /></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2>Usage</h2>
		<p>Shortcode: <code>[ucashpay amount="10" currency="USD" title="Donate" button="Donate now"]</code></p>
		<p>Or add the <strong>U.CASH Pay Button</strong> block in the editor.</p>
		<p>Webhook URL (paste into pay.u.cash &rarr; Account &rarr; Stores &rarr; Webhook URL): <code><?php echo esc_html($webhook_url); ?></code></p>
	</div>
	<?php
}

/* ---------------- Helpers ---------------- */

function ucashpay_embed_url($amount, $currency = 'USD', $title = '', $external = '', $redirect = '') {
	$base  = rtrim((string) get_option('ucashpay_base_url', 'https://pay.u.cash'), '/');
	$cloud = get_option('ucashpay_cloud_token');
	$qs    = http_build_query(array_filter([
		'cloud'              => $cloud,
		'amount'             => $amount,
		'currency'           => $currency,
		'title'              => $title,
		'external_reference' => $external,
		'redirect'           => $redirect,
	]));
	return $base . '/embed.php?' . $qs;
}

function ucashpay_render_button($amount, $currency = 'USD', $title = '', $button_text = 'Pay with U.CASH') {
	$url = ucashpay_embed_url($amount, $currency, $title);
	return sprintf(
		'<a class="ucashpay-button" href="%s" target="_blank" rel="noopener">%s</a>',
		esc_url($url),
		esc_html($button_text ?: 'Pay with U.CASH')
	);
}

/* ---------------- Shortcode ---------------- */

add_shortcode('ucashpay', function ($atts) {
	$a = shortcode_atts([
		'amount'   => '',
		'currency' => 'USD',
		'title'    => '',
		'external' => '',
		'redirect' => '',
		'button'   => 'Pay with U.CASH',
	], $atts, 'ucashpay');
	return ucashpay_render_button($a['amount'], $a['currency'], $a['title'], $a['button']);
});

/* ---------------- Block ---------------- */

add_action('init', function () {
	register_block_type(__DIR__ . '/blocks/ucashpay-button');
});

/* ---------------- Webhook (REST) ---------------- */

add_action('rest_api_init', function () {
	register_rest_route('ucashpay/v1', '/webhook', [
		'methods'             => 'POST',
		'callback'            => 'ucashpay_webhook',
		'permission_callback' => '__return_true',
	]);
});

function ucashpay_webhook(WP_REST_Request $request) {
	$raw    = $request->get_body();
	$sig    = $request->get_header('x_webhook_signature');
	if (!$sig) {
		$sig = $request->get_header('x-webhook-signature');
	}
	$secret = get_option('ucashpay_webhook_secret');
	$sdk    = new UcashPayIntegration(get_option('ucashpay_cloud_token'), get_option('ucashpay_base_url', 'https://pay.u.cash'));
	$r      = $sdk->verifyWebhook($raw, $sig, $secret);
	if (empty($r['verified'])) {
		return new WP_REST_Response(['error' => $r['error'] ?? 'verification failed'], 401);
	}
	do_action('ucashpay_payment_received', $r['transaction']);
	return ['ok' => true];
}

/* ---------------- Button styles ---------------- */

add_action('wp_enqueue_scripts', function () {
	wp_register_style('ucashpay', false, [], UCASHPAY_VERSION);
	wp_enqueue_style('ucashpay');
	wp_add_inline_style('ucashpay', '.ucashpay-button{display:inline-block;padding:10px 18px;background:#cc9933;color:#fff !important;text-decoration:none;border-radius:4px;font-weight:600}.ucashpay-button:hover{background:#b38829}');
});
