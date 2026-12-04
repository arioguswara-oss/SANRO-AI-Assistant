<?php
defined( 'ABSPATH' ) || exit;
final class SANRO_AI_AgenWebsite_Tracking {
	const AWB = '_woocommerce_agenwebsite_tracking_number';
	const CARRIER = '_woocommerce_agenwebsite_tracking_courier';
	const FULFILLMENT_AWB = '_aw_fulfillment_tracking_number';
	const FULFILLMENT_CARRIER = '_aw_fulfillment_courier';

	// Called only on the existing verified shipment path, after ownership checks.
	public static function read( $order, array $settings ): ?array {
		$awb = $order->get_meta( self::AWB, true );
		$carrier = $order->get_meta( self::CARRIER, true );
		$fawb = $order->get_meta( self::FULFILLMENT_AWB, true );
		$fcarrier = $order->get_meta( self::FULFILLMENT_CARRIER, true );
		if ( $awb === '' || $awb === null ) {
			$awb = $fawb;
			$carrier = $fcarrier;
		} elseif ( ( $carrier === '' || $carrier === null ) && $awb === $fawb ) {
			$carrier = $fcarrier;
		}
		if ( ! is_string( $awb ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9-]{5,63}\z/D', $awb ) || ! is_string( $carrier ) || ! preg_match( '/\A[A-Za-z0-9][A-Za-z0-9 ._-]{0,59}\z/D', $carrier ) ) {
			return null;
		}
		$result = array( 'awb' => $awb, 'carrier' => $carrier, 'status' => null );
		if ( $order->get_meta( '_aw_fulfillment_untrackable', true ) === 'yes' ) {
			return $result;
		}
		// Never infer shipment state from WooCommerce order status or mix different AWBs.
		if ( $awb === $fawb && $carrier === $fcarrier && $order->get_meta( '_aw_fulfillment_manual_awb', true ) !== 'yes' ) {
			$raw = $order->get_meta( '_aw_fulfillment_tracking_status', true );
			$states = array(
				'WAITING' => 'pre_transit', 'WAITING FOR PICK UP' => 'pre_transit',
				'PICKEDUP' => 'in_transit', 'PICKED UP' => 'in_transit', 'IN TRANSIT' => 'in_transit', 'ON PROCESS' => 'in_transit',
				'WITH DELIVERY COURIER' => 'out_for_delivery',
				'DELIVERED' => 'delivered', 'COMPLETED' => 'delivered',
				'CANCELED' => 'exception', 'CANCELLED' => 'exception', 'REJECTED' => 'exception', 'LOST/BROKEN' => 'exception', 'FORCE MAJEURE' => 'exception', 'FAILED PICKUP' => 'exception', 'IN TROUBLE' => 'exception', 'RETURN' => 'exception', 'RETURNED' => 'exception', 'IN PROCESS RETURN' => 'exception',
			);
			$result['status'] = is_string( $raw ) ? ( $states[ strtoupper( trim( $raw ) ) ] ?? null ) : null;
		}
		$url = null;
		// Static public courier URLs documented in AgenWebsite 9.3.0 source; no vendor API call.
		if ( strtolower( $carrier ) === 'jne' ) {
			$url = 'https://www.jne.co.id/tracking-package';
		} elseif ( strtolower( $carrier ) === 'pos' ) {
			$url = 'https://www.posindonesia.co.id/id/tracking/' . rawurlencode( $awb );
		} elseif ( $awb === $order->get_meta( self::AWB, true ) && $carrier === $order->get_meta( self::CARRIER, true ) ) {
			$url = SANRO_AI_Tracking_Link::metadata( $order, $settings );
		}
		// For other couriers, the existing buyer order page can provide native tracking.
		// Guest OTP verification is not a WooCommerce login; never expose an order key.
		if ( $url === null && function_exists( 'get_current_user_id' ) && function_exists( 'home_url' ) && method_exists( $order, 'get_customer_id' ) && method_exists( $order, 'get_view_order_url' ) ) {
			$uid = (int) get_current_user_id();
			if ( $uid > 0 && $uid === (int) $order->get_customer_id() ) {
				$host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
				$candidate = $order->get_view_order_url();
				if ( is_string( $candidate ) && ! preg_match( '/[?&](?:key|order_key)=/i', $candidate ) ) {
					$url = SANRO_AI_Tracking_Link::url( $candidate, $host );
				}
			}
		}
		if ( $url !== null ) {
			$result['tracking_url'] = $url;
		}
		return $result;
	}
}
