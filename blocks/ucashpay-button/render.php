<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo ucashpay_render_button(
	$attributes['amount'] ?? '10',
	$attributes['currency'] ?? 'USD',
	$attributes['title'] ?? '',
	$attributes['buttonText'] ?? 'Pay with U.CASH'
);
