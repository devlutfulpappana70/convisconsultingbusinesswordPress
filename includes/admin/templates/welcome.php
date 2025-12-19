<?php
/**
 * Template Welcome
 *
 * Welcome Template for admin panel
 *
 * @package Convis
 */

$allowed_html = [
	'a' => [
		'href'   => true,
		'target' => true,
	],
];

?>

<div class="convis-dashboard-pages convis-welcome-page">
    <div class="convis-welcome-wrapper">
        <div class="wrapper-left">
            <div class="theme-screenshot">
                <img src="<?php echo esc_url( get_template_directory_uri() . "/screenshot.png" ); ?>">
            </div>
        </div>
        <div class="wrapper-right">
            <div class="convis-welcome-title">
                <h3>
					<?php esc_html_e( 'Welcome to', 'convis' ); ?>
					<?php echo esc_html( wp_get_theme()->get( 'Name' ) ); ?>

                    <span class="version-theme">
						<?php esc_html_e( 'Version - ', 'convis' ); ?>
						<?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?>
					</span>
					<?php if ( is_child_theme() ) : ?>
                        <span class="version-theme">
						<?php esc_html_e( 'Parent Theme Version - ', 'convis' ); ?>
						<?php echo CONVIS_VERSION; ?>
					</span>
					<?php endif; ?>
                </h3>
                <p>
					<?php echo sprintf( __( '%s is already installed and ready to use! Let\'s build something impressive.', 'convis' ), CONVIS_NAME ); ?>
                </p>
            </div>
            <h6 class="convis-welcome-step-title"><?php echo __( 'Just complete the steps below:', 'convis' ); ?></h6>
            <ul>
                <li>
                    <span class="step-title">
                        <?php esc_html_e( 'Step 1', 'convis' ); ?>
                    </span>
					<?php echo sprintf(
						wp_kses( __( 'Check <a href="%s">Server status</a> to avoid errors with your WordPress.', 'convis' ), $allowed_html ),
						esc_url( admin_url( 'admin.php?page=convis_server_status' ) )
					); ?>
                </li>
                <li>
                    <span class="step-title">
                        <?php esc_html_e( 'Step 2', 'convis' ); ?>
                    </span>
					<?php esc_html_e( 'Install Required and recommended plugins.', 'convis' ); ?>
                </li>
                <li>
                    <span class="step-title">
                        <?php esc_html_e( 'Step 2', 'convis' ); ?>
                    </span>
					<?php esc_html_e( 'Import demo content', 'convis' ); ?>
                </li>
            </ul>
        </div>
    </div>
</div>