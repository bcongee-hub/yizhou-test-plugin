<?php
/**
 * Plugin Name: Yizhou Test Plugin
 * Description: 益粥管理工具外掛
 * Version: 1.0.0
 * Author: Yizhou
 * Text Domain: yizhou-test-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the admin menu page.
 */
function yizhou_add_admin_menu() {
	add_menu_page(
		'益粥工具',
		'益粥工具',
		'manage_options',
		'yizhou-tools',
		'yizhou_render_admin_page',
		'dashicons-admin-tools',
		80
	);
}
add_action( 'admin_menu', 'yizhou_add_admin_menu' );

/**
 * Render the admin page content.
 */
function yizhou_render_admin_page() {
	$today = current_time( 'Y-m-d' );
	?>
	<div class="wrap">
		<h1>益粥工具</h1>
		<p>歡迎使用益粥管理工具</p>
		<p>今天的日期：<?php echo esc_html( $today ); ?></p>
	</div>
	<?php
}
