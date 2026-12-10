<?php
/**
 * Front page. Update pages use the shared column layout.
 *
 * @package Hanagariya
 */

get_header();

if ( is_page_template( 'page-templates/update.php' ) ) {
	get_template_part( 'template-parts/update' );
} else {
	?>
	<main id="primary">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
	<?php
}

get_footer();
