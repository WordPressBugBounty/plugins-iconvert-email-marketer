<?php

namespace IconvertEmailMarketer\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NotificationsManager {
	/**
	 * Remote notifications were removed ( December 2026 ).
	 * Sites that ran an earlier version still have the twice-daily fetch scheduled and the feed cached:
	 * clear both once, in wp-admin.
	 */
	public static function clearLeftovers() {
		if ( ! is_admin() || get_option( 'iconvertem_remote_notifications_removed' ) ) {
			return;
		}

		wp_clear_scheduled_hook( NotificationsManager::class . '::onSchedule' );
		delete_transient( 'iconvertem_remote_notifications' );
		update_option( 'iconvertem_remote_notifications_removed', 1 );
	}
}
