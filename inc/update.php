<?php
/**
 * Update layout, category colors, and project rendering.
 *
 * @package Hanagariya
 */

/**
 * Color names editors can pick. Values live in the stylesheet.
 *
 * @return array<string, string>
 */
function hanagariya_color_choices(): array {
	return array(
		'orange' => 'כתום',
		'blue'   => 'כחול',
		'pink'   => 'ורוד',
		'green'  => 'ירוק',
	);
}

/**
 * One of the four color slugs, or an empty string.
 */
function hanagariya_sanitize_color( string $color ): string {
	return array_key_exists( $color, hanagariya_color_choices() ) ? $color : '';
}

/**
 * True on a page that uses the update template.
 */
function hanagariya_uses_update_layout(): bool {
	return is_page_template( 'page-templates/update.php' );
}

/**
 * Turn stored newlines into escaped lines with breaks.
 */
function hanagariya_html_lines( string $value, bool $allow_bold = false ): string {
	$safe = $allow_bold ? wp_kses( $value, array( 'b' => array() ) ) : esc_html( $value );
	return nl2br( $safe, false );
}

/**
 * Column width image size. Larger uploads are scaled down; smaller ones stay as they are.
 */
function hanagariya_image_size(): void {
	add_image_size( 'hanagariya-column', 1200, 0, false );
}
add_action( 'after_setup_theme', 'hanagariya_image_size' );

/**
 * Allow an SVG logo through the media library.
 *
 * @param array<string, string> $mimes Mime types.
 * @return array<string, string>
 */
function hanagariya_upload_mimes( array $mimes ): array {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'hanagariya_upload_mimes' );

/**
 * Keep WordPress from renaming a valid SVG.
 *
 * @param array<string, string> $data     File type data.
 * @param string                $file     Full path.
 * @param string                $filename Original name.
 * @param array<string, string> $mimes    Allowed mimes.
 * @return array<string, string>
 */
function hanagariya_svg_filetype( array $data, string $file, string $filename, ?array $mimes ): array {
	unset( $file, $mimes );
	if ( 'svg' === strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) ) {
		$data['ext']  = 'svg';
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'hanagariya_svg_filetype', 10, 4 );

/**
 * Pages use the classic editor. Posts keep the block editor.
 *
 * @param bool   $use       Whether the block editor is used.
 * @param string $post_type Post type.
 */
function hanagariya_use_block_editor( bool $use, string $post_type ): bool {
	if ( 'page' === $post_type ) {
		return false;
	}
	return $use;
}
add_filter( 'use_block_editor_for_post_type', 'hanagariya_use_block_editor', 10, 2 );

/**
 * The update template is the field group, so the empty content box goes away.
 */
function hanagariya_hide_update_editor(): void {
	$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( 'page-templates/update.php' === get_page_template_slug( $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'admin_init', 'hanagariya_hide_update_editor' );

/**
 * The front page title is the update name plus the site name.
 *
 * @param array<string, string> $parts Title parts.
 * @return array<string, string>
 */
function hanagariya_document_title( array $parts ): array {
	if ( is_front_page() && is_page() ) {
		$parts['title'] = get_the_title( get_queried_object_id() );
		$parts['site']  = get_bloginfo( 'name', 'display' );
		unset( $parts['tagline'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'hanagariya_document_title' );

/**
 * This site is Hebrew. Keep the document direction even before the language pack loads.
 *
 * @param string $output Attribute string.
 */
function hanagariya_language_attributes( string $output ): string {
	if ( false !== strpos( $output, 'dir=' ) ) {
		return (string) preg_replace( '/dir="[^"]*"/', 'dir="rtl"', $output );
	}
	return $output . ' dir="rtl"';
}
add_filter( 'language_attributes', 'hanagariya_language_attributes' );

/**
 * Mark update views and make sure the body is RTL.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function hanagariya_body_class( array $classes ): array {
	if ( hanagariya_uses_update_layout() ) {
		$classes[] = 'hanagariya-update';
	}
	if ( ! in_array( 'rtl', $classes, true ) ) {
		$classes[] = 'rtl';
	}
	return $classes;
}
add_filter( 'body_class', 'hanagariya_body_class' );

/**
 * Landing CSS and the scroll script load only on the update layout.
 */
function hanagariya_enqueue_assets(): void {
	if ( ! hanagariya_uses_update_layout() ) {
		return;
	}

	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'hanagariya-update',
		$uri . '/styles/screen.css',
		array(),
		(string) filemtime( $dir . '/styles/screen.css' )
	);

	wp_enqueue_script(
		'hanagariya-update',
		$uri . '/js/custom.js',
		array(),
		(string) filemtime( $dir . '/js/custom.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );

	wp_dequeue_script( '_s-scripts' );
	wp_dequeue_script( '_s-navigation' );
	wp_dequeue_script( 'jquery' );
	wp_dequeue_script( 'jquery-core' );
	wp_dequeue_script( 'jquery-migrate' );
}
add_action( 'wp_enqueue_scripts', 'hanagariya_enqueue_assets', 100 );

/**
 * Preload the two faces used in the fixed header.
 */
function hanagariya_preload_fonts(): void {
	if ( ! hanagariya_uses_update_layout() ) {
		return;
	}

	$uri   = get_template_directory_uri();
	$fonts = array(
		'/fonts/80-kb-Sharp.otf',
		'/fonts/Henri-Regular.otf',
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/otf" crossorigin>' . "\n",
			esc_url( $uri . $font )
		);
	}
}
add_action( 'wp_head', 'hanagariya_preload_fonts', 2 );

/**
 * Fixed logo, rule, date, and headline.
 *
 * @param array<string, mixed> $page    Update page fields.
 * @param array<string, mixed> $options Theme settings.
 */
function hanagariya_the_chrome( array $page, array $options ): void {
	$logo_id  = (int) ( $options['logo'] ?? 0 );
	$logo_url = (string) ( $options['logo_url'] ?? '' );
	$date     = trim( (string) ( $page['date'] ?? '' ) );
	$headline = trim( (string) ( $page['headline'] ?? '' ) );

	if ( '' === $headline ) {
		$headline = get_bloginfo( 'name' );
	}

	$logo_src = $logo_id ? (string) wp_get_attachment_url( $logo_id ) : '';
	?>
	<?php if ( '' !== $logo_src ) : ?>
		<a class="fixed logo" href="<?php echo esc_url( '' !== $logo_url ? $logo_url : home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="330" height="165">
		</a>
	<?php endif; ?>
	<svg class="fixed diag" preserveAspectRatio="none" aria-hidden="true"><line x1="0" y1="100%" x2="100%" y2="0"/></svg>
	<?php if ( '' !== $date ) : ?>
		<div class="fixed date"><?php echo esc_html( $date ); ?></div>
	<?php endif; ?>
	<h1 class="fixed headline"><?php echo hanagariya_html_lines( $headline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in hanagariya_html_lines(). ?></h1>
	<?php
}

/**
 * One column: title, color, opening blocks, then projects.
 *
 * @param array<string, mixed> $column Column row.
 * @param int                  $index  1-based order.
 */
function hanagariya_the_column( array $column, int $index ): void {
	$title = trim( (string) ( $column['title'] ?? '' ) );
	if ( '' === $title ) {
		return;
	}

	$raw_color = trim( (string) ( $column['color'] ?? '' ) );
	$hex_color = sanitize_hex_color( $raw_color );
	$slugs     = array_keys( hanagariya_color_choices() );
	$color     = hanagariya_sanitize_color( $raw_color );
	if ( '' === $color ) {
		$color = $slugs[ ( $index - 1 ) % count( $slugs ) ];
	}

	$style_vars = array();
	if ( $hex_color ) {
		$style_vars[] = '--c:' . esc_attr( $hex_color );
	}
	$number_color = sanitize_hex_color( trim( (string) ( $column['number_color'] ?? '' ) ) );
	if ( $number_color ) {
		$style_vars[] = '--badge-ink:' . esc_attr( $number_color );
	}
	$bg_color = sanitize_hex_color( trim( (string) ( $column['background_color'] ?? '' ) ) );
	if ( $bg_color ) {
		$style_vars[] = 'background-color:' . esc_attr( $bg_color );
	}
	$style = $style_vars ? ' style="' . implode( ';', $style_vars ) . '"' : '';

	$state   = array( 'eager' => true );
	$opening = is_array( $column['opening'] ?? null ) ? $column['opening'] : array();
	$items   = is_array( $column['items'] ?? null ) ? $column['items'] : array();
	?>
	<section class="col col--<?php echo esc_attr( $color ); ?>"<?php echo $style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> tabindex="0" aria-label="<?php echo esc_attr( $title ); ?>">
		<div class="col-inner">
			<div class="blk blk--badge"><div class="badge"><span><?php echo esc_html( (string) $index ); ?></span></div></div>
			<div class="blk blk--title"><h2 class="title"><?php echo esc_html( $title ); ?></h2></div>
			<?php
			foreach ( $opening as $block ) {
				if ( is_array( $block ) ) {
					hanagariya_the_opening_block( $block, $state );
				}
			}

			$valid = array();
			foreach ( $items as $item ) {
				if ( is_array( $item ) && '' !== trim( (string) ( $item['title'] ?? '' ) ) ) {
					$valid[] = $item;
				}
			}
			$last = count( $valid ) - 1;
			foreach ( $valid as $i => $item ) {
				hanagariya_the_project( $item, $state );
				if ( $i < $last ) {
					hanagariya_the_separator( ( 0 === ( ( $i + 1 ) % 2 ) ) ? 'up' : 'down' );
				}
			}
			?>
		</div>
	</section>
	<?php
}

/**
 * Opening block: text, quote, or image.
 *
 * @param array<string, mixed> $block Block row.
 * @param array<string, bool>  $state Eager-image flag.
 */
function hanagariya_the_opening_block( array $block, array &$state ): void {
	$layout = (string) ( $block['acf_fc_layout'] ?? '' );

	if ( 'text' === $layout ) {
		$body = trim( (string) ( $block['body'] ?? '' ) );
		if ( '' === $body ) {
			return;
		}
		echo '<div class="blk blk--text"><p class="body">';
		echo hanagariya_html_lines( $body, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</p></div>';
		return;
	}

	if ( 'quote' === $layout ) {
		$quote = trim( (string) ( $block['quote'] ?? '' ) );
		$by    = trim( (string) ( $block['attribution'] ?? '' ) );
		if ( '' !== $quote ) {
			echo '<div class="blk blk--quote"><p class="quote">' . hanagariya_html_lines( $quote ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( '' !== $by ) {
			echo '<div class="blk blk--text"><p class="body">' . esc_html( $by ) . '</p></div>';
		}
		return;
	}

	if ( 'image' === $layout ) {
		hanagariya_the_figure(
			(int) ( $block['image'] ?? 0 ),
			(string) ( $block['credit'] ?? '' ),
			! empty( $block['show_play'] ),
			(string) ( $block['video_url'] ?? '' ),
			$state
		);
	}
}

/**
 * A project row inside a column.
 *
 * @param array<string, mixed> $item  Project fields.
 * @param array<string, bool>  $state Eager-image flag.
 */
function hanagariya_the_project( array $item, array &$state ): void {
	$title = trim( (string) ( $item['title'] ?? '' ) );
	if ( '' === $title ) {
		return;
	}

	$image_id = (int) ( $item['image'] ?? 0 );
	$credit   = (string) ( $item['credit'] ?? '' );
	$play     = ! empty( $item['show_play'] );
	$video    = (string) ( $item['video_url'] ?? '' );
	$after    = 'after' === ( $item['image_position'] ?? 'before' );
	$subtitle = trim( (string) ( $item['subtitle'] ?? '' ) );
	$body     = trim( (string) ( $item['body'] ?? '' ) );

	if ( ! $after ) {
		hanagariya_the_figure( $image_id, $credit, $play, $video, $state );
	}

	echo '<div class="blk blk--heading"><h3 class="h3">' . esc_html( $title ) . '</h3></div>';

	if ( '' !== $subtitle ) {
		echo '<div class="blk blk--subheading"><h4 class="h4">' . hanagariya_html_lines( $subtitle ) . '</h4></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	if ( '' !== $body ) {
		echo '<div class="blk blk--text"><div class="body">';
		foreach ( preg_split( "/\n{2,}/", $body ) as $paragraph ) {
			$paragraph = trim( $paragraph );
			if ( '' === $paragraph ) {
				continue;
			}
			echo '<p>' . hanagariya_html_lines( $paragraph, true ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div></div>';
	}

	if ( $after ) {
		hanagariya_the_figure( $image_id, $credit, $play, $video, $state );
	}
}

/**
 * Image with a rotated credit and an optional play control.
 *
 * The first image in a column is eager. The rest are lazy.
 *
 * @param array<string, bool> $state Eager-image flag.
 */
function hanagariya_the_figure( int $image_id, string $credit, bool $show_play, string $video_url, array &$state ): void {
	if ( $image_id <= 0 ) {
		return;
	}

	$eager = ! empty( $state['eager'] );
	if ( $eager ) {
		$state['eager'] = false;
	}

	echo '<div class="blk blk--image"><figure class="fig">';
	if ( '' !== trim( $credit ) ) {
		echo '<span class="credit">' . esc_html( $credit ) . '</span>';
	}

	echo wp_get_attachment_image(
		$image_id,
		'hanagariya-column',
		false,
		array(
			'loading'  => $eager ? 'eager' : 'lazy',
			'decoding' => 'async',
			'sizes'    => '(max-width: 899px) 92vw, 27vw',
		)
	);

	if ( $show_play ) {
		hanagariya_the_play( $video_url );
	}

	echo '</figure></div>';
}

/**
 * Play control from the mockup. A video URL becomes a player only after a click.
 */
function hanagariya_the_play( string $video_url ): void {
	$video_url = trim( $video_url );
	$tag       = '' !== $video_url ? 'button' : 'span';
	$type      = 'button' === $tag ? ' type="button"' : '';
	$data      = '' !== $video_url ? ' data-video="' . esc_url( $video_url ) . '"' : '';
	$label     = '' !== $video_url ? ' aria-label="' . esc_attr__( 'Play video', '_s' ) . '"' : ' aria-hidden="true"';

	echo '<' . $tag . ' class="play"' . $type . $data . $label . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag is one of two literals, attributes escaped.
	echo '<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="46"/><path d="M40 30 L72 50 L40 70 Z"/></svg>';
	echo '</' . $tag . '>';
}

/**
 * Diagonal rule between projects. Direction alternates.
 */
function hanagariya_the_separator( string $direction ): void {
	$y1 = 'up' === $direction ? '100%' : '0';
	$y2 = 'up' === $direction ? '0' : '100%';
	echo '<div class="blk blk--separator"><svg class="sep" preserveAspectRatio="none" aria-hidden="true"><line x1="0" y1="' . esc_attr( $y1 ) . '" x2="100%" y2="' . esc_attr( $y2 ) . '"/></svg></div>';
}

/**
 * Footer shared by every update.
 *
 * @param array<string, mixed> $options Theme settings.
 */
function hanagariya_the_site_footer( array $options ): void {
	$color = hanagariya_sanitize_color( (string) ( $options['footer_color'] ?? 'pink' ) );
	if ( '' === $color ) {
		$color = 'pink';
	}
	$text  = trim( (string) ( $options['footer_text'] ?? '' ) );
	$links = is_array( $options['social'] ?? null ) ? $options['social'] : array();
	?>
	<footer class="footer footer--<?php echo esc_attr( $color ); ?>" id="footer">
		<div class="bg"></div>
		<svg class="sep" preserveAspectRatio="none" aria-hidden="true"><line x1="0" y1="100%" x2="100%" y2="0"/></svg>
		<?php if ( '' !== $text ) : ?>
			<p class="ftext"><?php echo hanagariya_html_lines( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<?php endif; ?>
		<?php if ( $links ) : ?>
			<div class="icons">
				<?php
				foreach ( $links as $link ) {
					if ( ! is_array( $link ) ) {
						continue;
					}
					$url     = (string) ( $link['url'] ?? '' );
					$network = (string) ( $link['network'] ?? '' );
					$icon    = hanagariya_social_icon( $network );
					if ( '' === $url || '' === $icon ) {
						continue;
					}
					$external = 0 === strpos( $url, 'http' );
					?>
					<a class="icon icon--<?php echo esc_attr( $network ); ?>" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $network ); ?>"<?php echo $external ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from hanagariya_social_icon(). ?>
					</a>
					<?php
				}
				?>
			</div>
		<?php endif; ?>
	</footer>
	<?php
}

/**
 * Inline icon for a known network. Empty string for anything else.
 */
function hanagariya_social_icon( string $network ): string {
	$icons = array(
		'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="none" stroke="currentColor" stroke-width="1.4"/><rect x="6.5" y="6.5" width="11" height="11" rx="3.2" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="2.6" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="15.3" cy="8.7" r=".8" fill="currentColor"/></svg>',
		'facebook'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="none" stroke="currentColor" stroke-width="1.4"/><path fill="currentColor" d="M13.2 19v-6.2h2.1l.3-2.4h-2.4V8.9c0-.7.2-1.2 1.2-1.2h1.3V5.6c-.2 0-1-.1-1.9-.1-1.9 0-3.2 1.2-3.2 3.3v1.8H8.5v2.4h2.1V19z"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="none" stroke="currentColor" stroke-width="1.4"/><path fill="currentColor" d="M10 9.2v5.6l5-2.8z"/></svg>',
		'tiktok'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="none" stroke="currentColor" stroke-width="1.4"/><path fill="currentColor" d="M14 7.2c.6 1.2 1.6 2 3 2.2v1.8c-1 0-2-.3-2.8-.9v4.4c0 2.2-1.7 4-4 4s-3.6-1.6-3.6-3.6 1.6-3.5 3.6-3.5c.2 0 .5 0 .7.1v1.9c-.2-.1-.4-.1-.7-.1-1 0-1.8.8-1.8 1.7s.8 1.7 1.8 1.7 1.8-.7 1.8-1.8V7.2H14z"/></svg>',
	);

	return $icons[ $network ] ?? '';
}

require get_template_directory() . '/inc/acf-fields.php';
require get_template_directory() . '/inc/seed.php';
