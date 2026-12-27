<?php
/**
 * Remove plugin data on uninstall.
 *
 * @package Surferfriends
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'surferfriends_settings' );
