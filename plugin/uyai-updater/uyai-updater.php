<?php
/**
 * Plugin Name:       UYAI Theme Updater
 * Description:       Offers new versions of the UYAI theme in Dashboard > Updates, read from the theme's public GitHub releases. No account or token needed.
 * Version:           1.1.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       uyai-updater
 *
 * @package uyai-updater
 */

defined( 'ABSPATH' ) || exit;

const UYAI_UPDATER_THEME = 'uyai';
const UYAI_UPDATER_CACHE = 'uyai_updater_release';

/**
 * GitHub repository (owner/name) that publishes the theme releases.
 *
 * @return string
 */
function uyai_updater_repo() {
	return (string) apply_filters( 'uyai_updater_repo', 'ypsource/Uyai' );
}

/**
 * Latest release: version, download package and release page. Cached; null when unavailable.
 *
 * @return array|null
 */
function uyai_updater_latest() {
	$cached = get_site_transient( UYAI_UPDATER_CACHE );
	if ( false !== $cached ) {
		return is_array( $cached ) ? $cached : null;
	}

	$repo     = uyai_updater_repo();
	$response = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'UYAI-Theme-Updater',
			),
		)
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		set_site_transient( UYAI_UPDATER_CACHE, 'unavailable', HOUR_IN_SECONDS );
		return null;
	}

	$data    = json_decode( wp_remote_retrieve_body( $response ), true );
	$version = ( is_array( $data ) && ! empty( $data['tag_name'] ) ) ? ltrim( (string) $data['tag_name'], 'vV' ) : '';
	$prefix  = 'https://github.com/' . $repo . '/releases/download/';
	$package = '';
	if ( $version && ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
		foreach ( $data['assets'] as $asset ) {
			// The theme ZIP is named uyai-<version>.zip (other release files are ignored).
			if ( isset( $asset['name'], $asset['browser_download_url'] )
				&& preg_match( '/^uyai-\d+(\.\d+)*\.zip$/', $asset['name'] )
				&& 0 === strpos( $asset['browser_download_url'], $prefix ) ) {
				$package = $asset['browser_download_url'];
				break;
			}
		}
	}
	if ( ! $version || ! $package ) {
		set_site_transient( UYAI_UPDATER_CACHE, 'unavailable', HOUR_IN_SECONDS );
		return null;
	}

	$release = array(
		'version' => $version,
		'package' => $package,
		'url'     => 'https://github.com/' . $repo . '/releases/tag/' . rawurlencode( (string) $data['tag_name'] ),
	);
	set_site_transient( UYAI_UPDATER_CACHE, $release, 6 * HOUR_IN_SECONDS );
	return $release;
}

/**
 * Add the theme to the pending updates when GitHub has a newer version.
 *
 * @param object|false $transient The update_themes site transient.
 * @return object|false
 */
function uyai_updater_check( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked[ UYAI_UPDATER_THEME ] ) ) {
		return $transient;
	}
	$release = uyai_updater_latest();
	if ( $release && version_compare( $release['version'], $transient->checked[ UYAI_UPDATER_THEME ], '>' ) ) {
		$transient->response[ UYAI_UPDATER_THEME ] = array(
			'theme'        => UYAI_UPDATER_THEME,
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => '6.6',
			'requires_php' => '7.4',
		);
	}
	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'uyai_updater_check' );

/**
 * "Check again" on the Updates screen should not wait for the cache.
 */
function uyai_updater_force_check() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Core's own force-check link; this only clears our cache.
	if ( isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ) ) {
		delete_site_transient( UYAI_UPDATER_CACHE );
	}
}
add_action( 'load-update-core.php', 'uyai_updater_force_check' );
add_action( 'load-themes.php', 'uyai_updater_force_check' );

/**
 * Add a "Check for updates now" link to the plugin's row on the Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function uyai_updater_action_links( $links ) {
	if ( current_user_can( 'update_themes' ) ) {
		$url = wp_nonce_url( admin_url( 'plugins.php?uyai_updater_check=1' ), 'uyai_updater_check' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Check for updates now', 'uyai-updater' ) . '</a>' );
	}
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'uyai_updater_action_links' );

/**
 * Handle the link: clear the caches, ask WordPress to check again, then show the Updates screen.
 */
function uyai_updater_manual_check() {
	if ( ! isset( $_GET['uyai_updater_check'], $_GET['_wpnonce'] ) || ! current_user_can( 'update_themes' ) ) {
		return;
	}
	check_admin_referer( 'uyai_updater_check' );

	delete_site_transient( UYAI_UPDATER_CACHE );
	delete_site_transient( 'update_themes' );
	wp_update_themes();

	wp_safe_redirect( add_query_arg( 'uyai_updater_checked', '1', self_admin_url( 'update-core.php' ) ) );
	exit;
}
add_action( 'admin_init', 'uyai_updater_manual_check' );

/**
 * After a manual check, say what GitHub reported.
 */
function uyai_updater_checked_notice() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only; the check itself was nonce-verified before the redirect.
	if ( ! isset( $_GET['uyai_updater_checked'] ) || ! current_user_can( 'update_themes' ) ) {
		return;
	}
	$release   = uyai_updater_latest();
	$installed = wp_get_theme( UYAI_UPDATER_THEME )->get( 'Version' );
	if ( ! $release ) {
		$class = 'notice notice-warning';
		$text  = __( 'UYAI Theme Updater could not read the latest release from GitHub. It will try again in about an hour, or click "Check for updates now" on the Plugins screen.', 'uyai-updater' );
	} elseif ( $installed && version_compare( $release['version'], $installed, '>' ) ) {
		$class = 'notice notice-info';
		/* translators: 1: latest version, 2: installed version. */
		$text = sprintf( __( 'UYAI %1$s is available (you have %2$s). Update it from the Themes list below.', 'uyai-updater' ), $release['version'], $installed );
	} else {
		$class = 'notice notice-success';
		/* translators: %s: installed version. */
		$text = sprintf( __( 'UYAI is up to date (%s).', 'uyai-updater' ), $installed ? $installed : $release['version'] );
	}
	printf( '<div class="%1$s is-dismissible"><p>%2$s</p></div>', esc_attr( $class ), esc_html( $text ) );
}
add_action( 'admin_notices', 'uyai_updater_checked_notice' );

/**
 * After the theme is updated, drop the cached release.
 *
 * @param WP_Upgrader $upgrader Upgrader instance.
 * @param array       $options  Update details.
 */
function uyai_updater_after_upgrade( $upgrader, $options ) {
	unset( $upgrader );
	if ( isset( $options['type'] ) && 'theme' === $options['type'] ) {
		delete_site_transient( UYAI_UPDATER_CACHE );
	}
}
add_action( 'upgrader_process_complete', 'uyai_updater_after_upgrade', 10, 2 );

/**
 * On deactivation, drop the cached release.
 */
function uyai_updater_deactivate() {
	delete_site_transient( UYAI_UPDATER_CACHE );
}
register_deactivation_hook( __FILE__, 'uyai_updater_deactivate' );
