<?php
/**
 * Demo seed. Idempotent: safe to run on every boot. Everything is found again by seed key.
 *
 * Run from a context with WP_ADMIN defined, because Polylang only exposes its
 * API in admin once a language exists.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/forms.php';
require_once __DIR__ . '/content-en.php';
require_once __DIR__ . '/content-es.php';

/**
 * Create the demo content and settings.
 *
 * @return array Summary of what exists after the run.
 */
function meridian_seed_run(): array {
	// Rank Math prints no front-end output until its setup is skipped (controller ruling R1),
	// and it reads ACF block fields only with its acf module on.
	update_option( 'rank_math_registration_skip', true );
	update_option( 'rank_math_wizard_completed', true );
	// Polylang sends the first admin page load within 30 seconds of activation to its setup
	// wizard, and shows a "Run the Setup Wizard" notice until it is dismissed. The seed sets the
	// languages up itself, so both only get in the way.
	delete_transient( 'pll_activation_redirect' );
	meridian_seed_dismiss_polylang_wizard();
	// If Rank Math has not saved its module list yet, start from its defaults rather than
	// writing 'acf' alone, which would switch off rich-snippet (the FAQ schema) and the rest.
	$stored  = array_values( array_filter( (array) get_option( 'rank_math_modules', array() ) ) );
	$modules = $stored ? $stored : array( 'link-counter', 'analytics', 'seo-analysis', 'sitemap', 'rich-snippet', 'woocommerce', 'buddypress', 'bbpress', 'acf', 'web-stories', 'content-ai', 'instant-indexing' );
	// Content AI needs a Rank Math account, so in the demo its editor badge would sit at a red 0/100.
	$wanted = array_values( array_diff( array_unique( array_merge( $modules, array( 'rich-snippet', 'acf' ) ) ), array( 'content-ai' ) ) );
	if ( $wanted !== $stored ) {
		update_option( 'rank_math_modules', $wanted );
	}

	meridian_seed_admin_preferences();
	meridian_seed_languages();
	meridian_seed_remove_default_forms();
	meridian_seed_remove_default_content();
	$forms = meridian_seed_forms();
	meridian_seed_site_details();
	$images  = meridian_seed_images();
	$content = meridian_seed_content( $forms, $images );
	meridian_seed_menus( $content );

	return array(
		'languages' => pll_languages_list(),
		'forms'     => $forms,
		'images'    => $images,
		'content'   => $content,
	);
}

/**
 * Mark Polylang's setup-wizard notice dismissed, the same way its own Skip button does
 * (PLL_Admin_Notices::dismiss(), option pll_dismissed_notices).
 */
function meridian_seed_dismiss_polylang_wizard(): void {
	if ( class_exists( 'PLL_Admin_Notices' ) ) {
		PLL_Admin_Notices::dismiss( 'wizard' );
		return;
	}
	$dismissed = (array) get_option( 'pll_dismissed_notices', array() );
	if ( ! in_array( 'wizard', $dismissed, true ) ) {
		$dismissed[] = 'wizard';
		update_option( 'pll_dismissed_notices', $dismissed );
	}
}

/**
 * The site's administrator: the "admin" login Playground creates, else the first administrator.
 * The seed runs with no current user, so it looks the account up explicitly.
 */
function meridian_seed_admin_id(): int {
	$user = get_user_by( 'login', 'admin' );
	if ( ! $user ) {
		$admins = get_users(
			array(
				'role'    => 'administrator',
				'number'  => 1,
				'orderby' => 'ID',
			)
		);
		$user   = $admins ? $admins[0] : null;
	}
	return $user ? (int) $user->ID : 0;
}

/**
 * Turn off the editor welcome guides for the administrator, so the first editor visit opens on
 * the page itself. Stored where the block editor keeps them: the wp_persisted_preferences user
 * meta, one array per editor scope plus a _modified time.
 */
function meridian_seed_admin_preferences(): void {
	$admin = meridian_seed_admin_id();
	if ( ! $admin ) {
		return;
	}
	global $wpdb;
	$key   = $wpdb->get_blog_prefix() . 'persisted_preferences';
	$prefs = get_user_meta( $admin, $key, true );
	$prefs = is_array( $prefs ) ? $prefs : array();
	$off   = array(
		'core/edit-post' => array( 'welcomeGuide', 'welcomeGuideTemplate' ),
		'core/edit-site' => array( 'welcomeGuide', 'welcomeGuideStyles', 'welcomeGuidePage', 'welcomeGuideTemplate' ),
	);
	foreach ( $off as $scope => $names ) {
		$prefs[ $scope ] = (array) ( $prefs[ $scope ] ?? array() );
		foreach ( $names as $name ) {
			$prefs[ $scope ][ $name ] = false;
		}
	}
	$prefs['_modified'] = gmdate( 'Y-m-d\TH:i:s.v\Z' );
	update_user_meta( $admin, $key, $prefs );
}

/**
 * Delete the "Hello world!" post and "Sample Page" WordPress installs, so no boilerplate stays
 * reachable by URL. Only the untouched defaults go: a post with a seed key is never removed.
 */
function meridian_seed_remove_default_content(): void {
	foreach ( array( 'post' => 'hello-world', 'page' => 'sample-page' ) as $type => $slug ) {
		$post = get_page_by_path( $slug, OBJECT, $type );
		if ( $post && ! get_post_meta( $post->ID, '_meridian_seed_key', true ) ) {
			wp_delete_post( $post->ID, true );
		}
	}
}

/** English (default, no URL prefix) and Spanish (/es/). */
function meridian_seed_languages(): void {
	foreach ( array( 'en_US', 'es_ES' ) as $locale ) {
		$slug = substr( $locale, 0, 2 );
		if ( ! PLL()->model->get_language( $slug ) ) {
			PLL()->model->languages->add(
				array(
					'locale'     => $locale,
					'term_group' => 'en_US' === $locale ? 0 : 1,
				)
			);
		}
	}
	PLL()->model->clean_languages_cache();
	flush_rewrite_rules( false );
}

/**
 * Spanish for every string the theme registers with Polylang, through Polylang's own string store.
 * Keyed by English source string, so it is safe to run again.
 */
function meridian_seed_site_details(): void {
	$es = array(
		meridian_site_detail_source( 'tagline' )   => 'Asesoría fiscal, de riesgos y de cumplimiento para empresas medianas.',
		meridian_site_detail_source( 'address' )   => '200 Lakeview Plaza, Oficina 1400, Chicago, IL 60601',
		meridian_site_detail_source( 'phone' )     => '(312) 555-0142',
		meridian_site_detail_source( 'email' )     => 'hello@meridian-advisory.example',
		meridian_site_detail_source( 'copyright' ) => 'Meridian Advisory. Todos los derechos reservados.',
		'Office'                                   => 'Oficina',
		'Phone'                                    => 'Teléfono',
		'Email'                                    => 'Correo electrónico',
		'Menu'                                     => 'Menú',
		'Language'                                 => 'Idioma',
		'Primary navigation'                       => 'Navegación principal',
		'Footer navigation'                        => 'Navegación del pie de página',
		'Page not found'                           => 'Página no encontrada',
		'The page you were looking for has moved or no longer exists.' => 'La página que busca se ha movido o ya no existe.',
		'Back to the home page'                    => 'Volver a la página de inicio',
		'Search results'                           => 'Resultados de la búsqueda',
	);
	foreach ( meridian_fluent_message_sources() as $key => $source ) {
		$es[ $source ] = meridian_fluent_message_es()[ $key ];
	}
	$lang = PLL()->model->get_language( 'es' );
	$mo   = new PLL_MO();
	$mo->import_from_db( $lang );
	foreach ( $es as $source => $translation ) {
		$mo->add_entry( $mo->make_entry( $source, $translation ) );
	}
	$mo->export_to_db( $lang );
}

/*
 * Block markup helpers used by content-en.php and content-es.php.
 */

/**
 * ACF block comment in the flat storage format, with the field-key references ACF needs.
 * A list of arrays is a repeater: `cards` => [ [ 'title' => ... ], ... ] becomes
 * `cards` = 2, `cards_0_title`, `_cards_0_title` = `field_meridian_card-grid_cards_title`, ...
 * Any other array (a link) is stored as the value.
 */
function meridian_seed_block( string $slug, array $data ): string {
	$prefix = 'field_meridian_' . $slug . '_';
	$flat   = array();
	foreach ( $data as $name => $value ) {
		if ( is_array( $value ) && array_is_list( $value ) ) {
			$flat[ $name ]       = count( $value );
			$flat[ '_' . $name ] = $prefix . $name;
			foreach ( $value as $i => $row ) {
				foreach ( $row as $sub => $sub_value ) {
					$flat[ "{$name}_{$i}_{$sub}" ]   = meridian_seed_value( $sub_value );
					$flat[ "_{$name}_{$i}_{$sub}" ] = $prefix . $name . '_' . $sub;
				}
			}
			continue;
		}
		$flat[ $name ]       = meridian_seed_value( $value );
		$flat[ '_' . $name ] = $prefix . $name;
	}
	return get_comment_delimited_block_content(
		'meridian/' . $slug,
		array(
			'name' => 'meridian/' . $slug,
			'data' => $flat,
			'mode' => 'preview',
		),
		''
	);
}

/** An attachment ID of 0 (image missing) is stored as an empty field. */
function meridian_seed_value( $value ) {
	return 0 === $value ? '' : $value;
}

/** ACF link field value. */
function meridian_seed_link( string $title, string $url ): array {
	return array(
		'title'  => $title,
		'url'    => $url,
		'target' => '',
	);
}

/** Core paragraph block. $html may hold inline markup. */
function meridian_seed_p( string $html ): string {
	return "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->";
}

/** Core h2 block. */
function meridian_seed_h2( string $text ): string {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->";
}

/** Core bulleted list block. */
function meridian_seed_ul( array $items ): string {
	$lis = '';
	foreach ( $items as $item ) {
		$lis .= "<!-- wp:list-item -->\n<li>" . esc_html( $item ) . "</li>\n<!-- /wp:list-item -->";
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">{$lis}</ul>\n<!-- /wp:list -->";
}

/*
 * Images.
 */

/** Theme photos, file name (no extension) => attachment title. Credits live in assets/images/CREDITS.md. */
function meridian_seed_image_titles(): array {
	return array(
		'chicago-lakefront'   => 'Chicago lakefront',
		'conference-room'     => 'Conference room',
		'hospital-corridor'   => 'Hospital corridor',
		'factory-robotics'    => 'Factory floor with robotics',
		'factory-floor'       => 'Factory floor',
		'tax-review'          => 'Reviewing tax papers',
		'compliance-document' => 'Compliance document',
		'team-meeting'        => 'Team meeting',
	);
}

/**
 * Import each theme photo into the media library once, found again by meta.
 * Works on a fresh boot from the theme folder alone. Alt text stays empty on purpose:
 * the photos are decorative, and one attachment serves both languages.
 *
 * @return array<string,int> name => attachment ID (0 when the file is missing).
 */
function meridian_seed_images(): array {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$out = array();
	foreach ( meridian_seed_image_titles() as $name => $title ) {
		$existing = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_meridian_seed_image', // phpcs:ignore
				'meta_value'  => $name, // phpcs:ignore
			)
		);
		if ( $existing ) {
			$out[ $name ] = (int) $existing[0];
			continue;
		}
		$file = get_theme_file_path( "assets/images/{$name}.jpg" );
		if ( ! is_readable( $file ) ) {
			$out[ $name ] = 0;
			continue;
		}
		$upload = wp_upload_bits( "{$name}.jpg", null, (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $upload['error'] ) ) {
			$out[ $name ] = 0;
			continue;
		}
		$id = wp_insert_attachment(
			array(
				'post_title'     => $title,
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
				'post_content'   => 'CC0 photo. Source and creator: assets/images/CREDITS.md in the Meridian theme.',
			),
			$upload['file']
		);
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		update_post_meta( $id, '_meridian_seed_image', $name );
		$out[ $name ] = (int) $id;
	}
	return $out;
}

/*
 * Pages and posts.
 */

/** Seed page keys in creation order (parents first) => parent key. */
function meridian_seed_page_tree(): array {
	return array(
		'home'            => '',
		'services'        => '',
		'service-tax'     => 'services',
		'service-risk'    => 'services',
		'industries'      => '',
		'industry-health' => 'industries',
		'industry-mfg'    => 'industries',
		'about'           => '',
		'contact'         => '',
		'privacy'         => '',
		'insights'        => '',
	) + ( meridian_seed_with_stress_page() ? array( 'stress' => '' ) : array() );
}

/**
 * The private "Layout test" page (9 cards, 12 FAQs, long copy) is for the local test suite only.
 * blueprint.local.json defines MERIDIAN_DEMO_STRESS before it runs the seed; the public
 * blueprint does not, so the shared demo never shows the page.
 */
function meridian_seed_with_stress_page(): bool {
	return defined( 'MERIDIAN_DEMO_STRESS' ) && MERIDIAN_DEMO_STRESS;
}

/** Content for one language. */
function meridian_seed_language_content( string $lang, callable $url, array $images, array $forms ): array {
	$img = array_map( 'intval', $images + array_fill_keys( array_keys( meridian_seed_image_titles() ), 0 ) );
	return 'es' === $lang
		? meridian_content_es( $url, $img, (int) $forms['es'] )
		: meridian_content_en( $url, $img, (int) $forms['en'] );
}

/**
 * A page's permalink in its language. On the first boot the languages are created in the same
 * request, so Polylang has not hooked its link filters and get_permalink() leaves out /es/.
 * Its links model adds the language prefix either way (and never twice).
 */
function meridian_seed_permalink( int $id, string $lang, bool $is_front = false ): string {
	$language = PLL()->model->get_language( $lang );
	if ( $is_front ) {
		return (string) PLL()->links_model->home_url( $language );
	}
	return (string) PLL()->links_model->add_language_to_link( get_permalink( $id ), $language );
}

/** Find a seeded post by key and language. */
function meridian_seed_find_post( string $key, string $lang, string $type = 'page' ): int {
	$ids = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'lang'        => '',
			'meta_key'    => '_meridian_seed_key', // phpcs:ignore
			'meta_value'  => $key . ':' . $lang, // phpcs:ignore
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/** Insert or update one post, tag it with its seed key and language. */
function meridian_seed_upsert( string $key, string $lang, array $args ): int {
	$args['post_author'] = meridian_seed_admin_id();
	$id                  = meridian_seed_find_post( $key, $lang, $args['post_type'] );
	if ( $id ) {
		$args['ID'] = $id;
		wp_update_post( wp_slash( $args ) );
	} else {
		$id = (int) wp_insert_post( wp_slash( $args ) );
		update_post_meta( $id, '_meridian_seed_key', $key . ':' . $lang );
	}
	pll_set_post_language( $id, $lang );
	return $id;
}

/**
 * Every seeded page and Insights post in both languages, linked as Polylang translations.
 *
 * Two passes: first every page exists with its final title, slug and parent, so permalinks are
 * real; then the content is written with links resolved to the right language's permalink.
 *
 * @param array $forms  Form IDs from meridian_seed_forms().
 * @param array $images Attachment IDs from meridian_seed_images().
 * @return array<string,array{en:int,es:int}> seed key => post IDs per language (pages and posts).
 */
function meridian_seed_content( array $forms, array $images ): array {
	$langs = array( 'en', 'es' );
	$ids   = array();

	// WordPress installs a draft "Privacy Policy" page that holds the privacy-policy slug.
	// Adopt it as the English privacy page so the slug stays clean, instead of privacy-policy-2.
	$core_privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $core_privacy && ! meridian_seed_find_post( 'privacy', 'en' ) && get_post( $core_privacy ) ) {
		update_post_meta( $core_privacy, '_meridian_seed_key', 'privacy:en' );
	}

	// Pass 1: page shells. The placeholder resolver only feeds titles and slugs here.
	$draft = array();
	foreach ( $langs as $lang ) {
		$draft[ $lang ] = meridian_seed_language_content( $lang, fn() => '#', $images, $forms );
	}
	foreach ( meridian_seed_page_tree() as $key => $parent ) {
		foreach ( $langs as $lang ) {
			$def                  = $draft[ $lang ]['pages'][ $key ];
			$ids[ $key ][ $lang ] = meridian_seed_upsert(
				$key,
				$lang,
				array(
					'post_type'    => 'page',
					'post_status'  => $def['status'] ?? 'publish',
					'post_title'   => $def['title'],
					'post_name'    => $def['slug'],
					'post_parent'  => $parent ? $ids[ $parent ][ $lang ] : 0,
					'post_excerpt' => $def['excerpt'] ?? '',
				)
			);
		}
		pll_save_post_translations( $ids[ $key ] );
	}

	// Front page and posts page per language. Polylang serves each language's translation;
	// its static-pages object was built before the options changed, so re-read them.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home']['en'] );
	update_option( 'page_for_posts', $ids['insights']['en'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy']['en'] );
	PLL()->options['redirect_lang'] = 1; // The Spanish front page lives at /es/, not /es/inicio/.
	if ( isset( PLL()->static_pages ) ) {
		PLL()->static_pages->init();
	}
	PLL()->model->clean_languages_cache();

	// Pass 2: content, with every internal link resolved in its own language.
	foreach ( $langs as $lang ) {
		$url  = function ( string $key ) use ( $ids, $lang ): string {
			return meridian_seed_permalink( $ids[ $key ][ $lang ], $lang, 'home' === $key );
		};
		$defs = meridian_seed_language_content( $lang, $url, $images, $forms );
		foreach ( array_keys( meridian_seed_page_tree() ) as $key ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $ids[ $key ][ $lang ],
						'post_content' => implode( "\n\n", $defs['pages'][ $key ]['content'] ),
					)
				)
			);
		}
		foreach ( $defs['posts'] as $key => $post ) {
			$category             = function_exists( 'pll_get_term' ) ? (int) pll_get_term( (int) get_option( 'default_category' ), $lang ) : 0;
			$ids[ $key ][ $lang ] = meridian_seed_upsert(
				$key,
				$lang,
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $post['title'],
					'post_name'     => $post['slug'],
					'post_excerpt'  => $post['excerpt'],
					'post_content'  => implode( "\n\n", $post['content'] ),
					'post_date'     => $post['date'],
					'post_date_gmt' => get_gmt_from_date( $post['date'] ),
					'post_category' => $category ? array( $category ) : array(),
				)
			);
		}
	}
	foreach ( array_keys( $draft['en']['posts'] ) as $key ) {
		pll_save_post_translations( $ids[ $key ] );
	}
	foreach ( $langs as $lang ) {
		meridian_seed_seo_meta( $draft[ $lang ]['seo'], $ids, $lang );
	}

	// The dev state endpoint reads the English page IDs from here.
	update_option( 'meridian_seed_pages', array_map( fn( $pair ) => $pair['en'], array_intersect_key( $ids, meridian_seed_page_tree() ) ) );
	return $ids;
}

/**
 * Rank Math focus keyword, meta description and SEO title for each seeded page and post.
 *
 * @param array  $seo  Seed key => keyword, description and optional title (content-{lang}.php).
 * @param array  $ids  Seed key => post IDs per language.
 * @param string $lang Language slug.
 */
function meridian_seed_seo_meta( array $seo, array $ids, string $lang ): void {
	foreach ( $seo as $key => $meta ) {
		$id = (int) ( $ids[ $key ][ $lang ] ?? 0 );
		if ( ! $id ) {
			continue;
		}
		update_post_meta( $id, 'rank_math_focus_keyword', $meta['keyword'] );
		update_post_meta( $id, 'rank_math_description', $meta['description'] );
		if ( ! empty( $meta['title'] ) ) {
			update_post_meta( $id, 'rank_math_title', $meta['title'] );
		}
	}
}

/*
 * Menus.
 */

/** Seed keys in each menu, in order. The label is the page title in that language. */
function meridian_seed_menu_items(): array {
	return array(
		'primary' => array( 'services', 'industries', 'about', 'insights', 'contact' ),
		'footer'  => array( 'service-tax', 'service-risk', 'industry-health', 'industry-mfg', 'insights', 'privacy' ),
	);
}

/** Menus per language for the primary and footer locations. */
function meridian_seed_menus( array $ids ): void {
	$assigned = array();
	foreach ( meridian_seed_menu_items() as $location => $keys ) {
		foreach ( array( 'en', 'es' ) as $lang ) {
			$name = ucfirst( $location ) . ' (' . strtoupper( $lang ) . ')';
			$menu = wp_get_nav_menu_object( $name );
			$id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $name );
			// Rebuild the items so a rerun never duplicates them.
			foreach ( (array) wp_get_nav_menu_items( $id ) as $item ) {
				wp_delete_post( $item->ID, true );
			}
			foreach ( $keys as $position => $key ) {
				wp_update_nav_menu_item(
					$id,
					0,
					array(
						'menu-item-title'     => get_the_title( $ids[ $key ][ $lang ] ),
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $ids[ $key ][ $lang ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $position + 1,
					)
				);
			}
			$assigned[ $location ][ $lang ] = $id;
		}
	}

	// Polylang free keeps one menu per location per language in its own option.
	$nav                        = (array) PLL()->options['nav_menus'];
	$nav[ get_stylesheet() ]    = $assigned;
	PLL()->options['nav_menus'] = $nav;
	set_theme_mod( 'nav_menu_locations', array_map( fn( $per_lang ) => $per_lang['en'], $assigned ) );
}
