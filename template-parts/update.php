<?php
/**
 * Column strip for an update page.
 *
 * @package Hanagariya
 */

$page_id = get_queried_object_id();
$fields  = function_exists( 'get_fields' ) ? get_fields( $page_id ) : array();
$options = function_exists( 'get_fields' ) ? get_fields( 'option' ) : array();

if ( ! is_array( $fields ) ) {
	$fields = array();
}

if ( ! is_array( $options ) ) {
	$options = array();
}

hanagariya_the_chrome( $fields, $options );

$columns = is_array( $fields['columns'] ?? null ) ? $fields['columns'] : array();
?>
<main id="primary" class="strip">
	<?php
	$index = 0;
	foreach ( $columns as $column ) {
		if ( ! is_array( $column ) ) {
			continue;
		}
		++$index;
		hanagariya_the_column( $column, $index );
	}
	?>
</main>
<?php
hanagariya_the_site_footer( $options );
