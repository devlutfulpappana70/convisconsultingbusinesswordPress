<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Convis
 */

use ConvisTheme\Classes\Convis_Helper as Helper;
use ConvisTheme\Classes\Convis_Post_Helper;

get_header();
?>

    <div class="<?php Helper::container() ?>">
        <div class="content-area">
            <div class="entry-posts">
				<?php
				if ( have_posts() ):
					/* Start the Loop */
					while ( have_posts() ): the_post();
						/*
						* Include the Post-Type-specific template for the content.
						* If you want to override this in a child theme, then include a file
						* called content-___.php (where ___ is the Post Type name) and that will be used instead.
						*/
						get_template_part( 'template-parts/contents/content' );

					endwhile;

					Convis_Post_Helper::pagination();
				else:
					get_template_part( 'template-parts/contents/content', 'none' );
				endif;
				?>
            </div>
        </div>
		<?php get_sidebar() ?>
    </div>

<?php
get_footer();
