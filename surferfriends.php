<?php
/**
 * Plugin Name:       Surferfriends – Surf, Don't Scroll
 * Plugin URI:        https://surferfriends.com/
 * Description:       Animated characters fly over your shop's products and guide visitors from item to item. Connects your shop to the Surferfriends service with a licence key.
 * Version:           1.0.1
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Bonlife Schweiz
 * Author URI:        https://bonlife.ch/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       surferfriends
 *
 * @package Surferfriends
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SURFERFRIENDS_VERSION', '1.0.1' );
define( 'SURFERFRIENDS_SCRIPT_URL', 'https://surferfriends.com/surferfriends.js' );
define( 'SURFERFRIENDS_OPTION', 'surferfriends_settings' );

/**
 * Default settings.
 *
 * @return array
 */
function surferfriends_defaults() {
	return array(
		'key'     => '',
		'figures' => '',
	);
}

/**
 * Current settings merged with defaults.
 *
 * @return array
 */
function surferfriends_get_settings() {
	$saved = get_option( SURFERFRIENDS_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( surferfriends_defaults(), $saved );
}

/**
 * Sanitize the settings on save.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function surferfriends_sanitize( $input ) {
	$out   = surferfriends_defaults();
	$input = is_array( $input ) ? $input : array();

	$raw_key     = isset( $input['key'] ) ? (string) wp_unslash( $input['key'] ) : '';
	$raw_figures = isset( $input['figures'] ) ? (string) wp_unslash( $input['figures'] ) : '';

	// The set-up page gives a ready-made code. Accept it pasted whole and pick out key and figures.
	if ( preg_match( '/data-sf-key\s*=\s*["\']([^"\']*)["\']/i', $raw_key, $m ) ) {
		if ( preg_match( '/data-sf-figures\s*=\s*["\']([^"\']*)["\']/i', $raw_key, $f ) ) {
			$raw_figures = $f[1];
		}
		$raw_key = $m[1];
	}

	$key = strtoupper( trim( sanitize_text_field( $raw_key ) ) );
	if ( '' === $key || preg_match( '/^SF-[A-Z0-9]{4}(-[A-Z0-9]{4}){3}$/', $key ) ) {
		$out['key'] = $key;
	} else {
		add_settings_error(
			SURFERFRIENDS_OPTION,
			'surferfriends_bad_key',
			esc_html__( 'The licence key looks wrong. It must look like SF-XXXX-XXXX-XXXX-XXXX.', 'surferfriends' )
		);
		$old        = surferfriends_get_settings();
		$out['key'] = $old['key'];
	}

	$figures        = preg_replace( '/[^A-Za-z0-9_,\-]/', '', sanitize_text_field( $raw_figures ) );
	$out['figures'] = trim( (string) $figures, ',' );

	return $out;
}

/**
 * Register the setting.
 */
function surferfriends_register_settings() {
	register_setting(
		'surferfriends_group',
		SURFERFRIENDS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'surferfriends_sanitize',
			'default'           => surferfriends_defaults(),
		)
	);
}
add_action( 'admin_init', 'surferfriends_register_settings' );

/**
 * Add the settings page.
 */
function surferfriends_admin_menu() {
	add_options_page(
		__( 'Surferfriends', 'surferfriends' ),
		__( 'Surferfriends', 'surferfriends' ),
		'manage_options',
		'surferfriends',
		'surferfriends_settings_page'
	);
}
add_action( 'admin_menu', 'surferfriends_admin_menu' );

/**
 * Settings link on the plugins list.
 *
 * @param array $links Existing links.
 * @return array
 */
function surferfriends_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=surferfriends' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'surferfriends' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'surferfriends_action_links' );

/**
 * Allowed HTML for the links on the settings page.
 *
 * @return array
 */
function surferfriends_allowed_html() {
	return array(
		'a' => array(
			'href'   => array(),
			'target' => array(),
			'rel'    => array(),
		),
	);
}

/**
 * Render the settings page.
 */
function surferfriends_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s = surferfriends_get_settings();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Surferfriends', 'surferfriends' ); ?></h1>
		<p>
			<?php esc_html_e( 'Enter the licence key you received by e-mail when you bought Surferfriends Shop Pro. Your shop then loads the Surferfriends script from surferfriends.com.', 'surferfriends' ); ?>
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'surferfriends_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="surferfriends_key"><?php esc_html_e( 'Licence key', 'surferfriends' ); ?></label></th>
					<td>
						<input type="text" id="surferfriends_key" name="<?php echo esc_attr( SURFERFRIENDS_OPTION ); ?>[key]" value="<?php echo esc_attr( $s['key'] ); ?>" class="regular-text" placeholder="SF-XXXX-XXXX-XXXX-XXXX" autocomplete="off" />
						<p class="description"><?php esc_html_e( 'You can also paste the whole code from the set-up page here. The plugin picks out your key and your figures. Leave empty to switch Surferfriends off in your shop.', 'surferfriends' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="surferfriends_figures"><?php esc_html_e( 'Figures (optional)', 'surferfriends' ); ?></label></th>
					<td>
						<input type="text" id="surferfriends_figures" name="<?php echo esc_attr( SURFERFRIENDS_OPTION ); ?>[figures]" value="<?php echo esc_attr( $s['figures'] ); ?>" class="large-text" autocomplete="off" />
						<p class="description">
							<?php
							echo wp_kses(
								sprintf(
									/* translators: %s: link to the Surferfriends set-up page */
									esc_html__( 'Filled in automatically when you paste the code from the %s page. Leave empty to offer all figures.', 'surferfriends' ),
									'<a href="' . esc_url( 'https://surferfriends.com/einrichter.html' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'set-up', 'surferfriends' ) . '</a>'
								),
								surferfriends_allowed_html()
							);
							?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Privacy', 'surferfriends' ); ?></h2>
		<p>
			<?php
			echo wp_kses(
				sprintf(
					/* translators: 1: privacy policy link, 2: terms link */
					esc_html__( 'Your shop loads the script from surferfriends.com. When a visitor opens a page, your licence key and your shop domain are sent to surferfriends.com to check the licence. See the %1$s and the %2$s.', 'surferfriends' ),
					'<a href="' . esc_url( 'https://surferfriends.com/privacy-en.html' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'privacy policy', 'surferfriends' ) . '</a>',
					'<a href="' . esc_url( 'https://surferfriends.com/terms-en.html' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'terms', 'surferfriends' ) . '</a>'
				),
				surferfriends_allowed_html()
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Load the Surferfriends script on the public site.
 */
function surferfriends_enqueue() {
	if ( is_admin() || is_feed() || is_customize_preview() ) {
		return;
	}
	$s = surferfriends_get_settings();
	if ( '' === $s['key'] ) {
		return;
	}
	wp_enqueue_script( 'surferfriends', SURFERFRIENDS_SCRIPT_URL, array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Version is managed by the remote service.
}
add_action( 'wp_enqueue_scripts', 'surferfriends_enqueue' );

/**
 * Add the data attributes the script reads and load it async, so a slow connection never holds up the shop page.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function surferfriends_script_tag( $tag, $handle ) {
	if ( 'surferfriends' !== $handle ) {
		return $tag;
	}
	$s    = surferfriends_get_settings();
	$attr = ' data-sf-key="' . esc_attr( $s['key'] ) . '"';
	if ( '' !== $s['figures'] ) {
		$attr .= ' data-sf-figures="' . esc_attr( $s['figures'] ) . '"';
	}
	if ( ! preg_match( '/\s(async|defer)[\s>=]/', $tag ) ) {
		$attr .= ' async';
	}
	return preg_replace( '/<script\s/', '<script' . $attr . ' ', $tag, 1 );
}
add_filter( 'script_loader_tag', 'surferfriends_script_tag', 10, 2 );
