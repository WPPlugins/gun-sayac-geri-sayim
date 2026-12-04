<?php
// Eklenti silinirken ayarı kaldırır.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'gunsayac_gs_credit' );
delete_transient( 'gunsayac_gs_catalog' );
