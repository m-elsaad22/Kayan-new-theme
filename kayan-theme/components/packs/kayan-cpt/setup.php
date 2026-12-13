<?php
/**
 * kayan-cpt — أنواع المنشورات والتصنيفات المخصصة (v1.3.0)
 * ════════════════════════════════════════════════════════════════
 * أقسام مستقلة مثل المقالات: خدمات، تقييمات، أسئلة، أسعار، سابقة أعمال، قبل/بعد.
 * تصنيفان مشتركان: المدن (hierarchical) + تصنيفات الخدمات.
 *
 * كل الأسماء الظاهرة تستخدم get_bloginfo('name') — لا أسماء ثابتة.
 * دعم كامل: has_archive + REST API + Dashicons + عناوين عربية.
 * SEO: كل CPT عام (public) وقابل للفهرسة، والأرشيف مفعّل، ومتوافق مع Rank Math.
 * ════════════════════════════════════════════════════════════════
 */

if ( ! function_exists( 'kayan_cpt_register' ) ) {

	function kayan_cpt_labels( $plural, $singular, $menu_icon = '' ) {
		return array(
			'name'               => $plural,
			'singular_name'      => $singular,
			'menu_name'          => $plural,
			'name_admin_bar'     => $singular,
			'add_new'            => 'إضافة جديد',
			'add_new_item'       => 'إضافة ' . $singular,
			'new_item'           => $singular . ' جديد',
			'edit_item'          => 'تعديل ' . $singular,
			'view_item'          => 'عرض ' . $singular,
			'all_items'          => 'كل ' . $plural,
			'search_items'       => 'بحث في ' . $plural,
			'not_found'          => 'لا توجد عناصر.',
			'not_found_in_trash' => 'لا توجد عناصر في سلة المهملات.',
		);
	}

	function kayan_cpt_register() {

		# ═══════════ 1) أنواع المنشورات المخصصة ═══════════

		# الخدمات — مقال متكامل لكل خدمة (كشف تسربات، عزل...) بدون اسم مدينة
		register_post_type( 'services', array(
			'labels'       => kayan_cpt_labels( 'الخدمات', 'خدمة' ),
			'public'       => true,
			'has_archive'  => 'services',
			'menu_position'=> 5,
			'menu_icon'    => 'dashicons-admin-tools',
			'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes' ),
			'show_in_rest' => true,
			'rest_base'    => 'services',
		) );

		# تقييمات العملاء
		register_post_type( 'reviews', array(
			'labels'       => kayan_cpt_labels( 'تقييمات العملاء', 'تقييم' ),
			'public'       => true,
			'has_archive'  => 'reviews',
			'menu_position'=> 6,
			'menu_icon'    => 'dashicons-star-filled',
			'rewrite'      => array( 'slug' => 'reviews', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'show_in_rest' => true,
			'rest_base'    => 'reviews',
		) );

		# الأسئلة الشائعة
		register_post_type( 'faqs', array(
			'labels'       => kayan_cpt_labels( 'الأسئلة الشائعة', 'سؤال' ),
			'public'       => true,
			'has_archive'  => 'faqs',
			'menu_position'=> 7,
			'menu_icon'    => 'dashicons-editor-help',
			'rewrite'      => array( 'slug' => 'faqs', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'custom-fields' ),
			'show_in_rest' => true,
			'rest_base'    => 'faqs',
		) );

		# خطط الأسعار
		register_post_type( 'pricing', array(
			'labels'       => kayan_cpt_labels( 'خطط الأسعار', 'خطة' ),
			'public'       => true,
			'has_archive'  => 'pricing',
			'menu_position'=> 8,
			'menu_icon'    => 'dashicons-tag',
			'rewrite'      => array( 'slug' => 'pricing', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'page-attributes' ),
			'show_in_rest' => true,
			'rest_base'    => 'pricing',
		) );

		# سابقة الأعمال
		register_post_type( 'portfolio', array(
			'labels'       => kayan_cpt_labels( 'سابقة الأعمال', 'عمل' ),
			'public'       => true,
			'has_archive'  => 'portfolio',
			'menu_position'=> 9,
			'menu_icon'    => 'dashicons-portfolio',
			'rewrite'      => array( 'slug' => 'portfolio', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'show_in_rest' => true,
			'rest_base'    => 'portfolio',
		) );

		# قبل وبعد
		register_post_type( 'before_after', array(
			'labels'       => kayan_cpt_labels( 'قبل وبعد', 'مقارنة' ),
			'public'       => true,
			'has_archive'  => 'before-after',
			'menu_position'=> 10,
			'menu_icon'    => 'dashicons-image-flip-horizontal',
			'rewrite'      => array( 'slug' => 'before-after', 'with_front' => false ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'show_in_rest' => true,
			'rest_base'    => 'before-after',
		) );

		# ═══════════ 2) التصنيفات المخصصة ═══════════

		# المدن — hierarchical، مشترك مع كل الأقسام + المقالات
		register_taxonomy( 'cities', array( 'post', 'services', 'reviews', 'faqs', 'pricing', 'portfolio', 'before_after' ), array(
			'labels'            => array(
				'name'          => 'المدن',
				'singular_name' => 'مدينة',
				'menu_name'     => 'المدن',
				'all_items'     => 'كل المدن',
				'edit_item'     => 'تعديل المدينة',
				'add_new_item'  => 'إضافة مدينة',
				'search_items'  => 'بحث في المدن',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'city', 'with_front' => false, 'hierarchical' => true ),
		) );

		# تصنيفات الخدمات — للخدمات وسابقة الأعمال فقط
		register_taxonomy( 'service_categories', array( 'services', 'portfolio' ), array(
			'labels'            => array(
				'name'          => 'تصنيفات الخدمات',
				'singular_name' => 'تصنيف خدمة',
				'menu_name'     => 'تصنيفات الخدمات',
				'all_items'     => 'كل التصنيفات',
				'edit_item'     => 'تعديل التصنيف',
				'add_new_item'  => 'إضافة تصنيف',
				'search_items'  => 'بحث في التصنيفات',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'service-category', 'with_front' => false, 'hierarchical' => true ),
		) );
	}
	add_action( 'init', 'kayan_cpt_register', 5 );

	/**
	 * Polylang + WP core rewrite `...(?:/([0-9]+))?` leaves page="" on
	 * /services/{slug}/ which 404s the CPT singular. Also add lang=ar
	 * so hide_default Arabic URLs resolve.
	 */
	function kayan_cpt_fix_singular_request( $vars ) {
		if ( ! is_array( $vars ) ) {
			return $vars;
		}
		if ( isset( $vars['page'] ) && ( '' === $vars['page'] || null === $vars['page'] ) ) {
			unset( $vars['page'] );
		}
		$cpts = array( 'services', 'reviews', 'faqs', 'pricing', 'portfolio', 'before_after' );
		foreach ( $cpts as $cpt ) {
			if ( ! empty( $vars[ $cpt ] ) && empty( $vars['lang'] ) && empty( $vars['kayan_lang'] ) ) {
				$vars['lang'] = function_exists( 'pll_default_language' ) ? (string) pll_default_language() : 'ar';
				if ( '' === $vars['lang'] ) {
					$vars['lang'] = 'ar';
				}
				break;
			}
		}
		return $vars;
	}
	add_filter( 'request', 'kayan_cpt_fix_singular_request', 0 );

	/**
	 * Resolve /services/{slug}/ by ID, bypassing Polylang language joins that 404
	 * name-based CPT queries even when the service exists (p=ID still works).
	 */
	function kayan_cpt_parse_singular_request( $wp ) {
		if ( is_admin() || ! is_object( $wp ) || empty( $wp->request ) ) {
			return;
		}
		$map = array(
			'services'     => 'services',
			'reviews'      => 'reviews',
			'faqs'         => 'faqs',
			'pricing'      => 'pricing',
			'portfolio'    => 'portfolio',
			'before-after' => 'before_after',
		);
		$path = trim( (string) $wp->request, '/' );
		if ( 0 === strpos( $path, 'en/' ) ) {
			$path = substr( $path, 3 );
		}
		foreach ( $map as $slug => $post_type ) {
			$prefix = $slug . '/';
			if ( 0 !== strpos( $path, $prefix ) ) {
				continue;
			}
			$name = trim( substr( $path, strlen( $prefix ) ), '/' );
			if ( '' === $name || false !== strpos( $name, '/' ) ) {
				continue;
			}
			$found = get_posts( array(
				'name'             => $name,
				'post_type'        => $post_type,
				'post_status'      => 'publish',
				'posts_per_page'   => 1,
				'suppress_filters' => true,
				'no_found_rows'    => true,
			) );
			if ( empty( $found ) ) {
				return;
			}
			$wp->query_vars = array(
				'post_type' => $post_type,
				'p'         => (int) $found[0]->ID,
			);
			return;
		}
	}
	add_action( 'parse_request', 'kayan_cpt_parse_singular_request', 1 );

	function kayan_cpt_register_singular_rewrites() {
		$cpts = array(
			'services'     => 'services',
			'reviews'      => 'reviews',
			'faqs'         => 'faqs',
			'pricing'      => 'pricing',
			'portfolio'    => 'portfolio',
			'before_after' => 'before-after',
		);
		foreach ( $cpts as $type => $slug ) {
			add_rewrite_rule(
				'^' . $slug . '/([^/]+)/?$',
				'index.php?lang=ar&' . $type . '=$matches[1]',
				'top'
			);
			add_rewrite_rule(
				'^en/' . $slug . '/([^/]+)/?$',
				'index.php?lang=en&' . $type . '=$matches[1]',
				'top'
			);
		}
	}
	add_action( 'init', 'kayan_cpt_register_singular_rewrites', 6 );

	# ═══ إعادة توليد روابط دائمة مرة واحدة بعد التفعيل ═══
	function kayan_cpt_flush() {
		kayan_cpt_register();
		kayan_cpt_register_singular_rewrites();
		flush_rewrite_rules();
	}
	add_action( 'after_switch_theme', 'kayan_cpt_flush' );

	# علم يضمن flush تلقائي مرة واحدة عند أول تحميل بعد تحديث القالب
	function kayan_cpt_maybe_flush() {
		if ( get_option( 'kayan_cpt_flushed_v131' ) !== 'yes' ) {
			flush_rewrite_rules();
			update_option( 'kayan_cpt_flushed_v131', 'yes' );
		}
	}
	add_action( 'init', 'kayan_cpt_maybe_flush', 99 );
}
