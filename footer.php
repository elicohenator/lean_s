	<?php if ( ! function_exists( 'hanagariya_uses_update_layout' ) || ! hanagariya_uses_update_layout() ) : ?>
	<footer id="colophon" class="site-footer">
		<div class="site-info">
			<a href="<?php echo esc_url( __( 'https://wordpress.org/', '_s' ) ); ?>">
				<?php
				/* translators: %s: CMS name, i.e. WordPress. */
				printf( esc_html__( 'Proudly powered by %s', '_s' ), 'WordPress' );
				?>
			</a>
			<span class="sep"> | </span>
				<?php
				/* translators: 1: Theme name, 2: Theme author. */
				printf(
					esc_html__( 'Theme: %1$s by %2$s.', '_s' ),
					esc_html( 'Lean _s' ),
					wp_kses_post( '<a href="https://www.elicohenator.xyz">Eli Cohen</a>' )
				);
				?>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
	<?php endif; ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
