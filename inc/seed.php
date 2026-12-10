<?php
/**
 * First-run content from the mockup. Runs once.
 *
 * @package Hanagariya
 */

/**
 * Create the first update page and theme settings.
 */
function hanagariya_seed(): void {
	if ( get_option( 'hanagariya_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	if ( get_transient( 'hanagariya_seeding' ) ) {
		return;
	}

	set_transient( 'hanagariya_seeding', 1, 5 * MINUTE_IN_SECONDS );

	$images = hanagariya_seed_images();
	$items  = hanagariya_seed_items( $images );

	if ( ! $images || ! $items ) {
		delete_transient( 'hanagariya_seeding' );
		return;
	}

	$credit = 'קדדיט קדדיט קדדיט קדדיט קדדיט';
	$intro  = 'אמנים יודעים ליצור, אבל לא תמיד יודעים איך להתפרנס מהיצירה שלהם. בשביל זה צריך, לצד הכישרון והעבודה הקשה בסטודיו, גם כלים עסקיים: לדעת לתמחר, להגיע לקהל ולנהל עסק עצמאי.';

	$artists = array(
		'title'   => 'פיתוח אמנים',
		'color'   => 'blue',
		'opening' => array(
			hanagariya_seed_image_block( $images['c2-shirt.jpg'], $credit ),
			hanagariya_seed_text_block( $intro ),
		),
		'items'   => array( $items['nitzotz'], $items['shemesh'] ),
	);

	$columns = array(
		array(
			'title'   => 'חלון ליצירה',
			'color'   => 'orange',
			'opening' => array(
				hanagariya_seed_image_block( $images['c1-workshop.jpg'], $credit ),
				hanagariya_seed_text_block( 'לונק (אריה) דרורי, ממייסדי קיבוץ יד מרדכי, הקים את הנגריה כדי לבנות דברים שאנשים צריכים. ארונות ושידות, דלתות וחלונות ואפילו חרבות מעץ לילדים שביקשו יפה. במשך עשרות שנים הייתה הנגריה, בגלגוליה השונים, חלק מחיי הקיבוץ.' ),
				hanagariya_seed_text_block( '75 שנה אחרי, רוח העשייה והיצירה של הנגריה הוותיקה מקבלת ביטוי חדש במרכז לאמנות, לתרבות ולריפוי שקם במקומה. מתוך השבר הגדול של שבעה באוקטובר, אנחנו מבקשים לבנות מוסד תרבות שיצמיח יוצרים מהדרום, יביא לעוטף אמנות מהארץ ומהעולם ויהיה עצירת חובה לכל מי שעובר באזור.' ),
				hanagariya_seed_text_block( 'בתערוכות ובהופעות של הנגריה, תושבי העוטף פוגשים אמנות מהארץ ומהעולם. ליוצרים המקומיים הנגריה היא בית מקצועי, עם חממות שנותנות להם כלים להתפרנס מהיצירה שלהם ולמצוא לה קהל. במיזמי היצירה בקהילה, תושבים שחוו אובדן וכאב נותנים קול, צבע ותנועה לסיפור שלהם, לפעמים בפעם הראשונה. היכולת ליצור יחד היא חלק מתהליך הריפוי של הקהילה ומבניית החוסן שלה.' ),
				hanagariya_seed_image_block( $images['c1-event.jpg'], $credit ),
				hanagariya_seed_text_block( '<b>בדיוורים הבאים</b> של הנגריה אנחנו גאים לשתף אתכם בכמה מהפרויקטים שלנו שכבר נגעו באלפי אנשים, ולתת הצצה למה שהולך לקרות פה ממש בקרוב.' ),
			),
			'items'   => array(),
		),
		$artists,
		array(
			'title'    => 'תערוכות',
			'color'    => 'pink',
			'opening'  => array(),
			'items'    => array( $items['seeds'] ),
		),
		array(
			'title'   => 'אמנות בקהילה',
			'color'   => 'green',
			'opening' => array(
				array(
					'acf_fc_layout' => 'quote',
					'quote'         => '״אתה הכאב, יושב אצלי בפינה כמו פולנייה טובה. אתה גר אצלי. תופס חצי בית. ואפילו לא משלם שכר דירה.״',
					'attribution'   => '— מתוך מונולוג של משתתפת בפרויקט ״פלטפורמא״',
				),
			),
			'items'   => array( $items['platforma'], $items['layers'], $items['sing'], $items['light'] ),
		),
		$artists,
	);

	$page_id = hanagariya_seed_page();
	if ( ! $page_id ) {
		delete_transient( 'hanagariya_seeding' );
		return;
	}

	update_field( 'date', '15 • 12 • 2026', $page_id );
	update_field( 'headline', "סיכומי\nשנה\nבנגריה", $page_id );
	update_field( 'columns', $columns, $page_id );

	update_field( 'logo', $images['logo.svg'], 'option' );
	update_field( 'logo_url', 'https://www.hangaria.com', 'option' );
	update_field( 'footer_text', "הנגריה\nמקום לתרבות ויצירה\nע״ש ברי ברלוביץ׳\nקיבוץ יד מרדכי", 'option' );
	update_field( 'footer_color', 'pink', 'option' );
	update_field(
		'social',
		array(
			array(
				'network' => 'instagram',
				'url'     => 'https://www.instagram.com/',
			),
			array(
				'network' => 'facebook',
				'url'     => 'https://www.facebook.com/',
			),
		),
		'option'
	);

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
	update_option( 'blogname', 'הנגריה' );
	update_option( 'blogdescription', '' );
	update_option( 'WPLANG', 'he_IL' );

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules();
	}

	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello instanceof WP_Post && 'publish' === $hello->post_status ) {
		wp_update_post(
			array(
				'ID'          => $hello->ID,
				'post_status' => 'draft',
			)
		);
	}

	update_option( 'hanagariya_seeded', 1 );
	delete_transient( 'hanagariya_seeding' );
}
add_action( 'init', 'hanagariya_seed', 30 );

/**
 * @return array<string, int>
 */
function hanagariya_seed_images(): array {
	$files = array(
		'logo.svg'        => 'הנגריה',
		'c1-workshop.jpg' => 'סדנה בנגריה',
		'c1-event.jpg'    => 'אירוע בנגריה',
		'c2-shirt.jpg'    => 'חולצה',
		'c2-circle.jpg'   => 'מעגל אמנים',
		'c3-seeds.jpg'    => 'זרעי קיץ',
		'c4-platforma.jpg' => 'פלטפורמא',
		'c4-layers.jpg'   => 'שכבות וחיבורים',
		'c4-light.jpg'    => 'רגעים של אור',
	);

	$ids = array();
	foreach ( $files as $file => $alt ) {
		$id = hanagariya_seed_attachment( $file, $alt );
		if ( ! $id ) {
			return array();
		}
		$ids[ $file ] = $id;
	}

	return $ids;
}

/**
 * Import one seed file into the media library.
 */
function hanagariya_seed_attachment( string $filename, string $alt ): int {
	$stored = get_option( 'hanagariya_seed_images', array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	if ( ! empty( $stored[ $filename ] ) && get_post( (int) $stored[ $filename ] ) ) {
		return (int) $stored[ $filename ];
	}

	$path = get_template_directory() . '/assets/seed/' . $filename;
	if ( ! is_readable( $path ) ) {
		return 0;
	}

	$contents = file_get_contents( $path );
	if ( false === $contents ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$upload = wp_upload_bits( $filename, null, $contents );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $filename );
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/jpeg',
			'post_title'     => $alt,
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	if ( 'image/svg+xml' !== $filetype['type'] ) {
		$meta = wp_generate_attachment_metadata( (int) $attachment_id, $upload['file'] );
		wp_update_attachment_metadata( (int) $attachment_id, $meta );
	}

	update_post_meta( (int) $attachment_id, '_wp_attachment_image_alt', $alt );

	$stored[ $filename ] = (int) $attachment_id;
	update_option( 'hanagariya_seed_images', $stored );

	return (int) $attachment_id;
}

/**
 * Project rows stored on the update page.
 *
 * @param array<string, int> $images Attachment IDs.
 * @return array<string, array<string, mixed>>
 */
function hanagariya_seed_items( array $images ): array {
	$credit = 'קדדיט קדדיט קדדיט קדדיט קדדיט';
	$items  = array(
		'nitzotz'   => array(
			'title'    => 'הניצוץ',
			'slug'     => 'hanitzotz',
			'subtitle' => 'תכנית האצה למעצבים מהעוטף',
			'position' => 'before',
			'image'    => 0,
			'play'     => 0,
			'body'     => array( '13 מעצבות ומעצבים מתחומי האופנה, הקרמיקה, העץ והצורפות השתתפו במחזור הראשון, בהובלת גילי גולן ובניהול לילך שחף. במשך שלושה חודשים הם תכננו קולקציות, תמחרו פריטים ובנו תכנית שיווק לעסק שלהם, בסדנאות ובליווי אישי.' ),
		),
		'shemesh'   => array(
			'title'    => 'שמש',
			'slug'     => 'shemesh',
			'subtitle' => "חממה מקצועית ועסקית\nלאמנים עצמאיים",
			'position' => 'before',
			'image'    => $images['c2-circle.jpg'],
			'play'     => 0,
			'body'     => array(
				'במחזור השני, שהסתיים לאחרונה, פיתחו המשתתפים גוף עבודות בליווי מקצועי ואוצרותי. בעשרה מפגשים הם הכירו את עולם הגלריות והאספנות, למדו איך להציג את העבודות שלהם והתנסו בתכנון תערוכה.',
				'לקראת המחזור השלישי חברנו למחלקה לתרבות וקהילה של ההסתדרות הציונית העולמית. המחזור הבא מתוכנן להתקיים בתל אביב ולהפגיש אמנים מיישובי הגבול בצפון ובדרום עם אוצרים, גלריות ואמנים שפועלים בעיר.',
			),
		),
		'seeds'     => array(
			'title'    => 'זרעי קיץ',
			'slug'     => 'zerei-kayitz',
			'subtitle' => '42 אמנים בנגריה הישנה',
			'position' => 'before',
			'image'    => $images['c3-seeds.jpg'],
			'play'     => 0,
			'body'     => array(
				'בין שולחנות העבודה של הנגריה הציגו 24 אמניות ואמנים מהעוטף ומהדרום את תערוכת הסיום של המחזור הראשון של ״שמש״. אלפי מבקרים הגיעו ליד מרדכי לראות את העבודות. את התערוכה אצרו יובל סער ושוע בן ארי, ואת החלל עיצב אריאל ערמוני.',
				"גפן ברקל שפירא | בתים שקטים\nגפן ברקל שפירא יוצרת בתים זעירים ממתכת. מרחוק הם נראים כמעט כתכשיטים. מקרוב רואים את הקירות המקומטים והנקובים. דווקא במתכת, חומר שאמור להגן, מורגשת השבריריות שקיבלה המילה ״בית״ מאז שבעה באוקטובר.\nלאורך התערוכה התקיימו שבעה אירועים, ובהם מפגשי אמן ושיחי גלריה. באחד מהם ערכה מרינה פוזנר שולחן של תוצרת מקומית מהעוטף ומהנגב המערבי והזמינה את הקהל לטעום את המקום.",
			),
		),
		'platforma' => array(
			'title'    => 'פלטפורמא',
			'slug'     => 'platforma',
			'subtitle' => '',
			'position' => 'before',
			'image'    => $images['c4-platforma.jpg'],
			'play'     => 0,
			'body'     => array( 'במשך כמה סופי שבוע נפגשו ביד מרדכי תושבי העוטף שחוו אובדן ופינוי בשבעה באוקטובר לסדנא יוצאת דופן. בליווי אנשי תיאטרון ופסיכולוגית שיקומית הם כתבו על מה שעברו ועיבדו את הסיפורים לקטעי משחק, תנועה ושירה. בערב הסיום הם הובילו את הקהל בשבילי הקיבוץ והציגו את הסיפורים שכתבו. לרבים מהם זו הייתה הפעם הראשונה מול קהל.' ),
		),
		'layers'    => array(
			'title'    => 'שכבות וחיבורים',
			'slug'     => 'shchavot',
			'subtitle' => '',
			'position' => 'after',
			'image'    => $images['c4-layers.jpg'],
			'play'     => 0,
			'body'     => array( "בחדר המוזיקה של יד מרדכי נפתחו באוקטובר שתי קבוצות יצירה לנשות העוטף והדרום, למשרתות מילואים, לבנות זוג של מילואימניקים ולנשות ואנשי קבע. את 12 המפגשים מנחות יחד אורית בן אריה, מטפלת באמנות, ועדי שגיא, אמנית רב־תחומית.\nדרך הצבע והחומר, כל אחת יכולה לתת ביטוי למה שהיא עוברת ולבחור מה לשתף ומה לשמור לעצמה. בתוך תקופה שדרשה מהן כל כך הרבה, יש להן מקום קבוע לחזור אליו, זמן ליצור ונשים שמכירות אותן קצת יותר ממפגש למפגש." ),
		),
		'sing'      => array(
			'title'    => 'שרים בלי פחד',
			'slug'     => 'sharim',
			'subtitle' => '',
			'position' => 'before',
			'image'    => 0,
			'play'     => 0,
			'body'     => array( 'כדי לשיר מול אחרים צריך לקחת אוויר פעמיים. פעם בשביל הקול ופעם בשביל האומץ. בסדנאות שהנחה גלעד לוי, סולן ״הפיל הכחול״, השתתפו נשים, נערות ומשפחות מהעוטף. במשך תשעה מפגשים למדו המשתתפים לעבוד עם הקול והנשימה, לאלתר ולהעז לשיר מול הקבוצה. בסיום חיכה לכל אחד מהם מפגש אישי באולפן, שבו הקליט שיר שבחר.' ),
		),
		'light'     => array(
			'title'    => 'רגעים של אור',
			'slug'     => 'regaim',
			'subtitle' => '',
			'position' => 'before',
			'image'    => $images['c4-light.jpg'],
			'play'     => 0,
			'body'     => array( 'בשדה צבי, ביד מרדכי, בדורות, במפלסים, בכוכב מיכאל, בנגבה ובשדה יואב נפגשים מדי שבוע כ־100 נשים וגברים כדי לרקוד. הכוריאוגרף ניר בן גל מגיע אליהם, וכל קבוצה יוצרת מתוך התנועות של האנשים בה. אפשר להצטרף גם בלי ניסיון במחול, ולתת לגוף לבטא משהו שעוד קשה לומר במילים.' ),
		),
	);

	$rows = array();
	foreach ( $items as $key => $item ) {
		$rows[ $key ] = array(
			'title'          => $item['title'],
			'subtitle'       => $item['subtitle'],
			'body'           => implode( "\n\n", $item['body'] ),
			'image'          => $item['image'] ? (int) $item['image'] : '',
			'credit'         => $item['image'] ? $credit : '',
			'image_position' => $item['position'],
			'show_play'      => (int) $item['play'],
			'video_url'      => '',
		);
	}

	return $rows;
}

/**
 * @return array<string, mixed>
 */
function hanagariya_seed_text_block( string $body ): array {
	return array(
		'acf_fc_layout' => 'text',
		'body'          => $body,
	);
}

/**
 * @return array<string, mixed>
 */
function hanagariya_seed_image_block( int $image_id, string $credit ): array {
	return array(
		'acf_fc_layout' => 'image',
		'image'         => $image_id,
		'credit'        => $credit,
		'show_play'     => 0,
		'video_url'     => '',
	);
}

/**
 * The first update page.
 */
function hanagariya_seed_page(): int {
	$existing = get_page_by_path( 'sikumin', OBJECT, 'page' );
	$postarr  = array(
		'post_title'     => 'סיכומי שנה',
		'post_name'      => 'sikumin',
		'post_status'    => 'publish',
		'post_type'      => 'page',
		'post_content'   => '',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	);

	if ( $existing instanceof WP_Post ) {
		$postarr['ID'] = $existing->ID;
		$page_id       = wp_update_post( $postarr, true );
	} else {
		$page_id = wp_insert_post( $postarr, true );
	}

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return 0;
	}

	update_post_meta( (int) $page_id, '_wp_page_template', 'page-templates/update.php' );

	return (int) $page_id;
}
