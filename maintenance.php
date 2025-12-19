<?php
/**
 * The template for maintenance mode
 *
 * @package Convis
 */

use ConvisTheme\Classes\Convis_Helper as Helper;

wp_head();

$maintenance_img      = Helper::get_option( 'maintenance_img', [ 'url' => CONVIS_ASSETS . '/img/maintenance.png' ] );
$maintenance_title    = Helper::get_option( 'maintenance_title', __( 'The site is currently down for maintenance', 'convis' ) );
$maintenance_subtitle = Helper::get_option( 'maintenance_subtitle', __( 'We apologize for any inconvenience caused', 'convis' ) );
$maintenance_page     = Helper::get_option( 'maintenance_page' );
?>
    <div class="convis-maintenance-page">
        <div class="container">
            <div class="maintenance-content">
                <div class="maintenance-img">
                    <img src="<?php echo esc_url( $maintenance_img[ 'url' ] ) ?>" alt="<?php esc_attr_e( 'Maintenance Mode', 'convis' ) ?>">
                </div>
                <h2 class="maintenance-title">
					<?php echo esc_html( $maintenance_title ); ?>
                </h2>
                <p><?php echo esc_html( $maintenance_subtitle ); ?></p>
            </div>
        </div>
    </div>
<?php
wp_footer();
