<?php
defined( 'ABSPATH' ) || exit;
/** A carrier must return already mapped native states. No vendor metadata or HTTP transport is assumed. */
interface SANRO_AI_Carrier_Adapter {
	public function snapshot( string $awb, string $carrier ): ?array;
}
final class SANRO_AI_Tracking_Engine {
	/** Internal/admin QA only; no public refresh route or default carrier transport exists. */
	static function refresh_order( $order, SANRO_AI_Carrier_Adapter $adapter ): array {
		if ( ! current_user_can( 'manage_options' ) || ! SANRO_AI_Feature_QA::enabled( 'SANRO_AI_TRACKING_QA' )
			|| ! SANRO_AI_Schema::ready() || ! is_a( $order, 'WC_Order' ) || $order->get_type() !== 'shop_order') return [ 'state' => 'denied' ];
		$shipment = SANRO_AI_Feature_QA::shipment( $order );
		if ($shipment === null) return [ 'state' => 'denied' ];
		$id = (int)$order->get_id();
$key        = SANRO_AI_Tracking_Cache::key( $id, $shipment );
		if ($key === '') return [ 'state' => 'denied' ];
		$cached = SANRO_AI_Tracking_Cache::cached( $key );
		if ($cached !== null) return [
			'state'    => SANRO_AI_Tracking_Cache::delivered( $cached ) ? 'delivered' : 'cached',
			'snapshot' => $cached
		];
		$lease = SANRO_AI_Tracking_Cache::acquire( $id, $shipment );
		if ($lease === null) return [ 'state' => 'limited_or_busy' ];
		try {
			// Another worker may have finished between the first read and acquisition.
			$cached = SANRO_AI_Tracking_Cache::cached( $key );
			if ($cached !== null) return [
				'state'    => SANRO_AI_Tracking_Cache::delivered( $cached ) ? 'delivered' : 'cached',
				'snapshot' => $cached
			];
			$payload = $adapter->snapshot( $shipment['awb'], $shipment['carrier'] );
			if ($payload === null || SANRO_AI_Tracking_Cache::normalize( $payload ) === null) return [ 'state' => 'invalid' ];
			if ( ! SANRO_AI_Tracking_Cache::store( $lease, $payload )) return [ 'state' => 'store_rejected' ];
			$snapshot = SANRO_AI_Tracking_Cache::cached( $key );
			return $snapshot === null ? [ 'state' => 'store_rejected' ] : [
				'state'    => SANRO_AI_Tracking_Cache::delivered( $snapshot ) ? 'delivered' : 'refreshed',
				'snapshot' => $snapshot
			];
		} catch ( Throwable $error ) {
			return [ 'state' => 'adapter_failed' ];
		} finally {
			SANRO_AI_Tracking_Cache::release( $key, $lease['lease'] );
		}
	}
}
