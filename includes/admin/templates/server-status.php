<?php
/**
 * Template Requirements
 *
 * Requirements Template for admin panel
 *
 * @package Convis
 */

global $wpdb;
$php_requirements                = 7.0;
$memory_limit_requirements       = 134217728;
$max_upload_size                 = 134217728;
$max_execution_time_requirements = 600;
$max_input_time_requirements     = 600;
$max_input_vars_requirements     = 3000;
?>
<div class="convis-dashboard-pages convis-server-status-page">
    <div class="convis-server-status-boxes">
        <div class="status-box">
            <h4><?php esc_html_e( 'WordPress Setting', 'convis' ) ?>:</h4>
            <div class="status-lists">
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Home URL', 'convis' ); ?>:</div>
                    <div class="content"><?php echo esc_html( home_url( '/' ) ); ?></div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Site Url', 'convis' ); ?>:</div>
                    <div class="content"><?php echo esc_html( site_url( '/' ) ); ?></div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Version', 'convis' ); ?>:</div>
                    <div class="content"><?php echo esc_html( get_bloginfo( 'version' ) ); ?></div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Language', 'convis' ); ?>:</div>
                    <div class="content"><?php echo get_locale(); ?></div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Memory Limit', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( $memory_limit_requirements > $this->memory_limit() ): ?>
                            <span class="message-info-error">
							<span class="dashicons dashicons-warning"></span>
							<?php
							echo esc_html( size_format( $this->memory_limit() ) );
							esc_html_e( ' - We recommend setting memory to be at least 128MB', 'convis' );
							?>
						</span>
                            <p class="note">
                                <a target="_blank" href="https://www.wpbeginner.com/wp-tutorials/fix-wordpress-memory-exhausted-error-increase-php-memory/">
									<?php esc_html_e( 'How to change memory settings.', 'convis' ); ?>
                                </a>
                            </p>
						<?php else:
							echo esc_html( size_format( $this->memory_limit() ) );
						endif; ?>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php echo esc_html( 'WP_DEBUG' ); ?></div>
                    <div class="content">
						<?php if ( defined( 'WP_DEBUG' ) and WP_DEBUG === true ): ?>
							<?php echo esc_html__( 'Enabled.', 'convis' ); ?>
                            <p class="note">
                                <a target="_blank" href="https://wordpress.org/support/article/debugging-in-wordpress/">
									<?php echo esc_html__( ' How to disable WP_DEBUG mode.', 'convis' ); ?>
                                </a>
                            </p>
						<?php else: ?>
							<?php echo esc_html__( 'Disabled.', 'convis' ); ?>
						<?php endif; ?>
                    </div>
                </div>
            </div>
            <h5><?php esc_html_e( 'Theme Config', 'convis' ) ?>:</h5>
            <div class="status-lists">
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Theme Name', 'convis' ); ?>:</div>
                    <div class="content"><?php echo esc_html( wp_get_theme()->get( 'Name' ) ); ?></div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Version', 'convis' ); ?>:</div>
                    <div class="content"><?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?></div>
                </div>
				<?php if ( is_child_theme() ) : ?>
                    <div class="single-status">
                        <div class="title"><?php esc_html_e( 'Parent Theme Version', 'convis' ); ?>:</div>
                        <div class="content"><?php echo CONVIS_VERSION; ?></div>
                    </div>
				<?php endif; ?>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Author', 'convis' ); ?>:</div>
                    <div class="content">
                        <a href="<?php echo esc_url_raw( wp_get_theme()->get( 'AuthorURI' ) ) ?>" target="_blank">
							<?php echo esc_html( wp_get_theme()->get( 'Author' ) ); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="status-box">
            <h4><?php esc_html_e( 'Server Setting', 'convis' ) ?></h4>
            <div class="status-lists">
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'PHP Version', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( version_compare( phpversion(), $php_requirements, '<' ) ): ?>
                            <span class="message-info-error">
							<span class="dashicons dashicons-warning"></span>
							<?php
							echo esc_html( phpversion() );
							esc_html_e( ' - We recommend a minimum PHP version of ', 'convis' );
							echo esc_html( $php_requirements );
							?>
						</span>
						<?php else:
							echo esc_html( phpversion() );
						endif; ?>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Post Max Size', 'convis' ); ?>:</div>
                    <div class="content">
						<?php echo esc_html( size_format( $this->let_to_num( ( ini_get( 'post_max_size' ) ) ) ) ) ?>
                        <p class="note">
							<?php esc_html_e( 'You cannot upload images, themes, and plugins that have a size bigger than this value.', 'convis' ); ?>
                            <a target="_blank" href="http://www.wpbeginner.com/wp-tutorials/how-to-increase-the-maximum-file-upload-size-in-wordpress/">
								<?php esc_html_e( 'If you want to change this setting please read this guide', 'convis' ); ?>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Max Execution Time', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( $max_execution_time_requirements > ini_get( 'max_execution_time' ) ): ?>
                            <span class="message-info-error">
							<span class="dashicons dashicons-warning"></span>
							<?php
							echo esc_html( ini_get( 'max_execution_time' ) );
							esc_html_e( ' - We recommend setting max execution time to at least ', 'convis' );
							echo esc_html( $max_execution_time_requirements );
							?>
						</span>
                            <p class="note">
                                <a target="_blank" href="https://code.tutsplus.com/tutorials/how-to-increase-max_execution_time-in-php--cms-37017">
									<?php echo esc_html__( 'To see how you can change this please read this guide', 'convis' ); ?>
                                </a>
                            </p>
						<?php else:
							echo esc_html( ini_get( 'max_execution_time' ) );
						endif; ?>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'PHP Max Input Time', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( $max_input_time_requirements > ini_get( 'max_input_time' ) ): ?>
                            <span class="message-info-error">
							<span class="dashicons dashicons-warning"></span>
							<?php
							echo esc_html( ini_get( 'max_input_time' ) );
							esc_html_e( ' - We recommend setting max execution time to at least ', 'convis' );
							echo esc_html( $max_input_time_requirements );
							?>
						</span>
                            <p class="note">
                                <a target="_blank" href="http://www.wpbeginner.com/wp-tutorials/how-to-increase-the-maximum-file-upload-size-in-wordpress/">
									<?php echo esc_html__( 'To see how you can change this please read this guide', 'convis' ); ?>
                                </a>
                            </p>
						<?php else:
							echo esc_html( ini_get( 'max_input_time' ) );
						endif; ?>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'PHP Max Input Vars', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( $max_input_vars_requirements > ini_get( 'max_input_vars' ) ): ?>
                            <span class="message-info-error">
							<span class="dashicons dashicons-warning"></span>
							<?php
							echo esc_html( ini_get( 'max_input_vars' ) );
							esc_html_e( ' - We recommend setting max execution time to at least ', 'convis' );
							echo esc_html( $max_input_vars_requirements );
							?>
						</span>
                            <p class="note">
                                <a target="_blank" href="http://www.wpbeginner.com/wp-tutorials/how-to-increase-the-maximum-file-upload-size-in-wordpress/">
									<?php echo esc_html__( 'To see how you can change this please read this guide', 'convis' ); ?>
                                </a>
                            </p>
						<?php else:
							echo esc_html( ini_get( 'max_input_vars' ) );
						endif; ?>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'MySql Version', 'convis' ); ?>:</div>
                    <div class="content"><?php echo( ! empty( $wpdb->is_mysql ) ? $wpdb->db_version() : '' ); ?></div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'Max upload size', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( $max_upload_size > wp_max_upload_size() ): ?>
                            <span class="message-info-error">
							<span class="dashicons dashicons-warning"></span>
							<?php
							echo esc_html( size_format( wp_max_upload_size() ) );
							esc_html_e( ' - We recommend minimum value: 128 MB.', 'convis' );
							?>
						</span>
                            <p class="note">
                                <a target="_blank" href="http://www.wpbeginner.com/wp-tutorials/how-to-increase-the-maximum-file-upload-size-in-wordpress/">
									<?php esc_html_e( 'To see how you can change this please read this guide', 'convis' ); ?>
                                </a>
                            </p>
						<?php else:
							echo esc_html( size_format( wp_max_upload_size() ) );
						endif; ?>
                    </div>
                </div>
                <div class="single-status">
                    <div class="title"><?php esc_html_e( 'SimpleXML', 'convis' ); ?>:</div>
                    <div class="content">
						<?php if ( ! extension_loaded( 'simplexml' ) ): ?>
                            <span class="message-info-error">
							<?php esc_html_e( 'To ensure successful installation of demo content The SimpleXML extension should be installed on your web server. Please contact your hosting provider to install and activate SimpleXML extension.', 'convis' ) ?>
						</span>
						<?php else:
							echo esc_html__( 'Enabled', 'convis' );
						endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>