<?php
/**
 * Imports the theme's campaign portrait into the WordPress Media Library and
 * assigns it to the Campaign picture field on the Inspiration page.
 */
function projecttheme_assign_inspiration_campaign_portrait() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$page = get_page_by_path( 'inspiration', OBJECT, 'page' );
	if ( ! $page ) {
		return;
	}

	$modules = (array) get_post_meta( $page->ID, 'page_modules', true );
	$campaign_row = false;
	foreach ( $modules as $row => $module ) {
		if (
			'inspiration_section' === $module
			&& 'campaign' === get_post_meta( $page->ID, 'page_modules_' . $row . '_variant', true )
		) {
			$campaign_row = $row;
			break;
		}
	}

	if ( false === $campaign_row ) {
		return;
	}

	$source = get_theme_file_path( '/assets/images/inspiration/adventurer-portrait.png' );
	if ( ! is_readable( $source ) ) {
		return;
	}
	$source_hash = hash_file( 'sha256', $source );

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$attachment_ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_projecttheme_inspiration_campaign_portrait',
			'meta_value'     => $source_hash,
		)
	);

	$attachment_id = $attachment_ids ? (int) $attachment_ids[0] : 0;
	if ( ! $attachment_id ) {
		$temp_file = wp_tempnam( basename( $source ) );
		if ( ! $temp_file || ! copy( $source, $temp_file ) ) {
			if ( $temp_file ) {
				wp_delete_file( $temp_file );
			}
			return;
		}

		$attachment_id = media_handle_sideload(
			array(
				'name'     => 'adventurer-portrait.png',
				'tmp_name' => $temp_file,
			),
			$page->ID
		);

		if ( is_wp_error( $attachment_id ) ) {
			wp_delete_file( $temp_file );
			return;
		}

		update_post_meta( $attachment_id, '_projecttheme_inspiration_campaign_portrait', $source_hash );
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', 'Red-haired adventurer wearing armor' );
	}

	$portrait_meta_key = 'page_modules_' . $campaign_row . '_campaign_portrait';
	if ( (int) get_post_meta( $page->ID, $portrait_meta_key, true ) !== $attachment_id ) {
		update_post_meta( $page->ID, $portrait_meta_key, $attachment_id );
		update_post_meta( $page->ID, '_' . $portrait_meta_key, 'field_ins_campaign_portrait' );
	}
}
add_action( 'admin_init', 'projecttheme_assign_inspiration_campaign_portrait' );

/** Imports the recap elf and assigns it to the Recap figure field. */
function projecttheme_assign_inspiration_recap_figure() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$page = get_page_by_path( 'inspiration', OBJECT, 'page' );
	if ( ! $page ) {
		return;
	}

	$modules = (array) get_post_meta( $page->ID, 'page_modules', true );
	$recap_row = false;
	foreach ( $modules as $row => $module ) {
		if (
			'inspiration_section' === $module
			&& 'recap' === get_post_meta( $page->ID, 'page_modules_' . $row . '_variant', true )
		) {
			$recap_row = $row;
			break;
		}
	}

	if ( false === $recap_row ) {
		return;
	}

	$source = get_theme_file_path( '/assets/images/inspiration/recap-elf.png' );
	if ( ! is_readable( $source ) ) {
		return;
	}
	$source_hash = hash_file( 'sha256', $source );

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$attachment_ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_projecttheme_inspiration_recap_elf',
			'meta_value'     => $source_hash,
		)
	);

	$attachment_id = $attachment_ids ? (int) $attachment_ids[0] : 0;
	if ( ! $attachment_id ) {
		$temp_file = wp_tempnam( basename( $source ) );
		if ( ! $temp_file || ! copy( $source, $temp_file ) ) {
			if ( $temp_file ) {
				wp_delete_file( $temp_file );
			}
			return;
		}

		$attachment_id = media_handle_sideload(
			array(
				'name'     => 'recap-elf.png',
				'tmp_name' => $temp_file,
			),
			$page->ID
		);

		if ( is_wp_error( $attachment_id ) ) {
			wp_delete_file( $temp_file );
			return;
		}

		update_post_meta( $attachment_id, '_projecttheme_inspiration_recap_elf', $source_hash );
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', 'Dark-haired elf archer in a fur cloak' );
	}

	$figure_meta_key = 'page_modules_' . $recap_row . '_figure';
	if ( (int) get_post_meta( $page->ID, $figure_meta_key, true ) !== $attachment_id ) {
		update_post_meta( $page->ID, $figure_meta_key, $attachment_id );
		update_post_meta( $page->ID, '_' . $figure_meta_key, 'field_ins_figure' );
	}
}
add_action( 'admin_init', 'projecttheme_assign_inspiration_recap_figure' );
