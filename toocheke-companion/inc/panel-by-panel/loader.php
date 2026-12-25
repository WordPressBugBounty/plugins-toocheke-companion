<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'toocheke_pbp_button' ) ) {
	function toocheke_pbp_button( $label = '' ) {
		do_action( 'toocheke_pbp_button', $label );
	}
}

class Toocheke_PBP_Settings {

	public static function is_enabled() {
		if ( defined( 'TOOCHEKE_PBP_DISABLE' ) && TOOCHEKE_PBP_DISABLE ) {
			return false;
		}
		return 1 === (int) get_option( 'toocheke-pbp-enabled', 0 );
	}

	public static function register() {
		add_settings_section(
			'toocheke_pbp_section',
			__( 'Panel-by-Panel Reading', 'toocheke-companion' ),
			array( __CLASS__, 'render_section' ),
			'toocheke-options-page'
		);
		add_settings_field( 'toocheke-pbp-enabled', __( 'Enable panel-by-panel reading', 'toocheke-companion' ), array( __CLASS__, 'render_enabled' ), 'toocheke-options-page', 'toocheke_pbp_section' );
		register_setting( 'toocheke-settings', 'toocheke-pbp-enabled', array( 'sanitize_callback' => 'absint' ) );
		add_settings_field( 'toocheke-pbp-devices', __( 'Show the Panel-by-Panel button on', 'toocheke-companion' ), array( __CLASS__, 'render_devices' ), 'toocheke-options-page', 'toocheke_pbp_section' );
		register_setting( 'toocheke-settings', 'toocheke-pbp-devices', array( 'sanitize_callback' => array( __CLASS__, 'sanitize_devices' ) ) );
		add_settings_field( 'toocheke-pbp-autolaunch', __( 'Open automatically on phones', 'toocheke-companion' ), array( __CLASS__, 'render_autolaunch' ), 'toocheke-options-page', 'toocheke_pbp_section' );
		register_setting( 'toocheke-settings', 'toocheke-pbp-autolaunch', array( 'sanitize_callback' => 'absint' ) );
	}

	public static function sanitize_devices( $value ) {
		return 'touch' === $value ? 'touch' : 'all';
	}

	public static function render_section() {
		echo '<p>' . esc_html__( 'Lets readers step through a page one panel at a time. Mark the panels on each comic or manga chapter edit screen. Turn this off and none of its code loads.', 'toocheke-companion' ) . '</p>';
		if ( defined( 'TOOCHEKE_PBP_DISABLE' ) && TOOCHEKE_PBP_DISABLE ) {
			echo '<p><strong>' . esc_html__( 'Disabled by TOOCHEKE_PBP_DISABLE in wp-config.php.', 'toocheke-companion' ) . '</strong></p>';
		}
	}

	public static function render_enabled() {
		?>
		<input type="checkbox" name="toocheke-pbp-enabled" value="1" <?php checked( 1, (int) get_option( 'toocheke-pbp-enabled', 0 ) ); ?> />
		<?php esc_html_e( 'Check for Yes', 'toocheke-companion' ); ?>
		<?php
	}

	public static function render_devices() {
		$value = get_option( 'toocheke-pbp-devices', 'all' );
		?>
		<select name="toocheke-pbp-devices">
			<option value="all" <?php selected( $value, 'all' ); ?>><?php esc_html_e( 'All devices', 'toocheke-companion' ); ?></option>
			<option value="touch" <?php selected( $value, 'touch' ); ?>><?php esc_html_e( 'Phones and tablets only', 'toocheke-companion' ); ?></option>
		</select>
		<?php
	}

	public static function render_autolaunch() {
		?>
		<input type="checkbox" name="toocheke-pbp-autolaunch" value="1" <?php checked( 1, (int) get_option( 'toocheke-pbp-autolaunch', 0 ) ); ?> />
		<?php esc_html_e( 'Open panel-by-panel view automatically for phone visitors on pages that have panels', 'toocheke-companion' ); ?>
		<?php
	}
}

if ( Toocheke_PBP_Settings::is_enabled() ) {
	require_once __DIR__ . '/class-toocheke-pbp.php';
	new Toocheke_PBP();
}
