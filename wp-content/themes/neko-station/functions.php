<?php
/**
 * Neko Station - chức năng của giao diện.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEKO_VER', '1.2.3' );

/* ------------------------------------------------------------------
 * Thiết lập chung
 * ---------------------------------------------------------------- */
function neko_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array( 'primary' => 'Menu chính' ) );
	add_image_size( 'neko-poster', 600, 800, true );
	add_image_size( 'neko-square', 600, 600, true );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
}
add_action( 'after_setup_theme', 'neko_setup' );

function neko_assets() {
	wp_enqueue_style(
		'neko-fonts',
		'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;800&family=Dela+Gothic+One&family=Zen+Kaku+Gothic+New:wght@900&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'neko-style', get_stylesheet_uri(), array(), NEKO_VER );
	wp_enqueue_script( 'neko-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), NEKO_VER, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'neko-theme',
		'NEKO',
		array(
			'ajax'      => admin_url( 'admin-ajax.php' ),
			'orderLink' => esc_url_raw( get_theme_mod( 'neko_order_link', '' ) ),
			'authNonce' => wp_create_nonce( 'neko_auth' ),
			'checkoutUrl' => esc_url_raw( ( $cp = get_page_by_path( 'dat-hang' ) ) ? get_permalink( $cp ) : home_url( '/dat-hang/' ) ),
			'orderNonce'   => wp_create_nonce( 'neko_order' ),
			'contactNonce' => wp_create_nonce( 'neko_contact' ),
			'zaloPhone'    => '0946665705',
			'couponNonce'  => wp_create_nonce( 'neko_coupon' ),
			'qrUrl'        => 'https://animelist.id.vn/wp-content/uploads/2026/12/qr-thanh-toan-animelist.jpg',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'neko_assets' );

/* Áp dụng giao diện sáng/tối đã chọn trước khi trang vẽ, tránh bị chớp */
function neko_theme_flash_guard() {
	echo "<script>try{var t=localStorage.getItem('neko.theme');if(t){document.documentElement.setAttribute('data-theme',t)}}catch(e){}</script>\n";
}
add_action( 'wp_head', 'neko_theme_flash_guard', 1 );

/* ------------------------------------------------------------------
 * Kiểu nội dung: Kho phim (anime) và Cửa hàng (san_pham)
 * ---------------------------------------------------------------- */
function neko_register_types() {
	register_post_type(
		'anime',
		array(
			'labels'        => array(
				'name'               => 'Kho phim',
				'singular_name'      => 'Anime',
				'add_new'            => 'Thêm anime',
				'add_new_item'       => 'Thêm anime mới',
				'edit_item'          => 'Sửa anime',
				'new_item'           => 'Anime mới',
				'view_item'          => 'Xem anime',
				'all_items'          => 'Tất cả anime',
				'search_items'       => 'Tìm anime',
				'not_found'          => 'Chưa có anime nào',
				'not_found_in_trash' => 'Thùng rác trống',
				'menu_name'          => 'Kho phim',
			),
			'public'        => true,
			'has_archive'   => 'kho-phim',
			'rewrite'       => array( 'slug' => 'phim' ),
			'menu_icon'     => 'dashicons-video-alt3',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
		)
	);
	register_taxonomy(
		'the_loai',
		'anime',
		array(
			'labels'            => array(
				'name'          => 'Thể loại',
				'singular_name' => 'Thể loại',
				'add_new_item'  => 'Thêm thể loại',
				'edit_item'     => 'Sửa thể loại',
				'all_items'     => 'Tất cả thể loại',
				'search_items'  => 'Tìm thể loại',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'the-loai' ),
		)
	);

	register_post_type(
		'san_pham',
		array(
			'labels'        => array(
				'name'               => 'Cửa hàng',
				'singular_name'      => 'Sản phẩm',
				'add_new'            => 'Thêm sản phẩm',
				'add_new_item'       => 'Thêm sản phẩm mới',
				'edit_item'          => 'Sửa sản phẩm',
				'new_item'           => 'Sản phẩm mới',
				'view_item'          => 'Xem sản phẩm',
				'all_items'          => 'Tất cả sản phẩm',
				'search_items'       => 'Tìm sản phẩm',
				'not_found'          => 'Chưa có sản phẩm nào',
				'not_found_in_trash' => 'Thùng rác trống',
				'menu_name'          => 'Cửa hàng',
			),
			'public'        => true,
			'has_archive'   => 'cua-hang-cu',
			'rewrite'       => array( 'slug' => 'san-pham-cu' ),
			'menu_icon'     => 'dashicons-cart',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest'  => true,
		)
	);
	register_taxonomy(
		'danh_muc',
		'san_pham',
		array(
			'labels'            => array(
				'name'          => 'Danh mục',
				'singular_name' => 'Danh mục',
				'add_new_item'  => 'Thêm danh mục',
				'edit_item'     => 'Sửa danh mục',
				'all_items'     => 'Tất cả danh mục',
				'search_items'  => 'Tìm danh mục',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'danh-muc' ),
		)
	);
}
add_action( 'init', 'neko_register_types' );

/* Tìm kiếm trong anime, sản phẩm và tin tức; mỗi trang lưới hiện 24 mục */
function neko_pre_get_posts( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_search() ) {
		$q->set( 'post_type', array( 'anime', 'product', 'san_pham', 'post' ) );
	}
	if ( $q->is_post_type_archive( array( 'anime', 'san_pham' ) ) || $q->is_tax( array( 'the_loai', 'danh_muc' ) ) || $q->is_category() || $q->is_home() ) {
		$q->set( 'posts_per_page', 24 );
	}
}
add_action( 'pre_get_posts', 'neko_pre_get_posts' );

/* ------------------------------------------------------------------
 * Ô nhập liệu trong trang quản trị
 * ---------------------------------------------------------------- */
function neko_meta_boxes() {
	add_meta_box( 'neko_anime', 'Thông tin phim và danh sách tập', 'neko_anime_box', 'anime', 'normal', 'high' );
	add_meta_box( 'neko_product', 'Giá bán', 'neko_product_box', 'san_pham', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'neko_meta_boxes' );

function neko_anime_box( $post ) {
	wp_nonce_field( 'neko_save', 'neko_nonce' );
	$year = get_post_meta( $post->ID, '_neko_year', true );
	$eps  = get_post_meta( $post->ID, '_neko_episodes', true );
	?>
	<p>
		<label for="neko_year"><strong>Năm phát hành</strong></label><br>
		<input type="number" id="neko_year" name="neko_year" min="1960" max="2100" value="<?php echo esc_attr( $year ); ?>" style="width:120px">
	</p>
	<p>
		<label for="neko_episodes"><strong>Danh sách tập</strong> (mỗi dòng một tập)</label><br>
		<textarea id="neko_episodes" name="neko_episodes" rows="12" style="width:100%;font-family:monospace" placeholder="Tập 1: Khởi đầu | https://example.com/tap-1.mp4&#10;Tập 2: Gặp gỡ | https://www.youtube.com/watch?v=xxxxxxxxxxx"><?php echo esc_textarea( $eps ); ?></textarea>
	</p>
	<p class="description">
		Cách viết: <code>Tên tập | Link video</code>. Link có thể là file .mp4/.webm, YouTube, Vimeo hoặc một link nhúng (iframe) bất kỳ.
		Dòng chỉ có tên tập (không có link) vẫn hiện trong danh sách nhưng chưa phát được.
	</p>
	<?php
}

function neko_product_box( $post ) {
	wp_nonce_field( 'neko_save', 'neko_nonce' );
	$price = get_post_meta( $post->ID, '_neko_price', true );
	$old   = get_post_meta( $post->ID, '_neko_old_price', true );
	?>
	<p>
		<label for="neko_price"><strong>Giá (₫)</strong></label><br>
		<input type="number" id="neko_price" name="neko_price" min="0" step="1000" value="<?php echo esc_attr( $price ); ?>" style="width:100%">
	</p>
	<p>
		<label for="neko_old_price"><strong>Giá cũ (₫)</strong>, không bắt buộc</label><br>
		<input type="number" id="neko_old_price" name="neko_old_price" min="0" step="1000" value="<?php echo esc_attr( $old ); ?>" style="width:100%">
	</p>
	<p class="description">Ảnh sản phẩm: dùng khung "Ảnh đại diện" ở cột bên phải.</p>
	<?php
}

function neko_save( $post_id ) {
	if ( ! isset( $_POST['neko_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['neko_nonce'] ) ), 'neko_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$type = get_post_type( $post_id );

	if ( 'anime' === $type ) {
		update_post_meta( $post_id, '_neko_year', isset( $_POST['neko_year'] ) ? absint( $_POST['neko_year'] ) : 0 );
		$raw   = isset( $_POST['neko_episodes'] ) ? wp_unslash( $_POST['neko_episodes'] ) : '';
		$clean = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$title = sanitize_text_field( $parts[0] );
			$url   = isset( $parts[1] ) ? esc_url_raw( $parts[1] ) : '';
			if ( '' === $title && '' === $url ) {
				continue;
			}
			$clean[] = $title . ( $url ? ' | ' . $url : '' );
		}
		update_post_meta( $post_id, '_neko_episodes', implode( "\n", $clean ) );
	}

	if ( 'san_pham' === $type ) {
		update_post_meta( $post_id, '_neko_price', isset( $_POST['neko_price'] ) ? absint( $_POST['neko_price'] ) : 0 );
		update_post_meta( $post_id, '_neko_old_price', isset( $_POST['neko_old_price'] ) ? absint( $_POST['neko_old_price'] ) : 0 );
	}
}
add_action( 'save_post', 'neko_save' );

/* ------------------------------------------------------------------
 * Hàm dùng chung cho các template
 * ---------------------------------------------------------------- */
function neko_episodes( $post_id ) {
	$raw = (string) get_post_meta( $post_id, '_neko_episodes', true );
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$p     = explode( '|', $line, 2 );
		$out[] = array(
			'title' => trim( $p[0] ),
			'url'   => isset( $p[1] ) ? trim( $p[1] ) : '',
		);
	}
	return $out;
}

function neko_price( $n ) {
	return number_format( (int) $n, 0, ',', '.' ) . ' ₫';
}

function neko_ep_name( $i ) {
	$names = array( 'Khởi đầu', 'Gặp gỡ định mệnh', 'Lời hứa dưới trăng', 'Thử thách đầu tiên', 'Bí mật được hé lộ', 'Con đường phía trước', 'Trận chiến bên bờ sông', 'Ký ức xa xôi', 'Ngã rẽ', 'Đêm trước cơn bão', 'Giao tranh', 'Bình minh mới' );
	return $names[ ( $i - 1 ) % count( $names ) ];
}

/* Ảnh bìa tự tạo cho mục chưa có ảnh đại diện */
function neko_art( $seed, $label = '' ) {
	$h     = crc32( (string) $seed ) & 0xffffffff;
	$a     = $h % 360;
	$b     = ( $a + 40 + ( ( $h >> 3 ) % 70 ) ) % 360;
	$kanji = array( '剣', '星', '夢', '桜', '龍', '猫', '月', '風', '雪', '炎' );
	$k     = $kanji[ $h % count( $kanji ) ];
	$lines = array();
	$line  = '';
	foreach ( preg_split( '/\s+/u', trim( (string) $label ) ) as $w ) {
		if ( '' === $w ) {
			continue;
		}
		if ( '' !== $line && mb_strlen( $line . ' ' . $w, 'UTF-8' ) > 11 ) {
			$lines[] = $line;
			$line    = $w;
		} else {
			$line = trim( $line . ' ' . $w );
		}
	}
	if ( '' !== $line ) {
		$lines[] = $line;
	}
	$lines = array_slice( $lines, 0, 3 );
	$text  = '';
	foreach ( $lines as $i => $l ) {
		$text .= '<text x="22" y="' . ( 330 + $i * 30 ) . '" font-family="Be Vietnam Pro,system-ui,sans-serif" font-weight="800" font-size="25" fill="#ffffff">' . esc_html( $l ) . '</text>';
	}
	$id = 'g' . $h;
	return '<svg viewBox="0 0 300 420" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
		. '<defs><linearGradient id="' . $id . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="hsl(' . $a . ' 80% 58%)"/><stop offset="1" stop-color="hsl(' . $b . ' 70% 18%)"/></linearGradient>'
		. '<linearGradient id="' . $id . 's" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#000000" stop-opacity="0"/><stop offset="1" stop-color="#000000" stop-opacity=".62"/></linearGradient></defs>'
		. '<rect width="300" height="420" fill="url(#' . $id . ')"/>'
		. '<circle cx="205" cy="128" r="64" fill="hsl(' . $b . ' 95% 82%)" opacity=".9"/>'
		. '<text x="205" y="158" text-anchor="middle" font-size="86" font-family="Zen Kaku Gothic New,Hiragino Sans,Yu Gothic,sans-serif" font-weight="900" fill="hsl(' . $a . ' 70% 30%)" opacity=".55">' . $k . '</text>'
		. '<polygon points="0,300 70,205 130,275 190,190 300,310 300,420 0,420" fill="hsl(' . $b . ' 60% 20%)" opacity=".85"/>'
		. '<polygon points="0,350 90,270 170,340 240,275 300,340 300,420 0,420" fill="hsl(' . $a . ' 55% 14%)" opacity=".9"/>'
		. '<rect y="230" width="300" height="190" fill="url(#' . $id . 's)"/>' . $text . '</svg>';
}

function neko_cover( $post_id, $size = 'neko-poster' ) {
	static $first = true;
	if ( has_post_thumbnail( $post_id ) ) {
		$attrs = array(
			'loading'  => $first ? 'eager' : 'lazy',
			'decoding' => $first ? 'sync' : 'async',
			'alt'      => get_the_title( $post_id ),
		);
		if ( $first ) {
			$attrs['fetchpriority'] = 'high';
			$first                  = false;
		}
		return get_the_post_thumbnail( $post_id, $size, $attrs );
	}
	$first = false;
	return neko_art( $post_id . get_the_title( $post_id ), get_the_title( $post_id ) );
}

/* Menu dự phòng khi chưa tạo menu trong Giao diện > Menu */
function neko_menu_fallback() {
	$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : get_post_type_archive_link( 'san_pham' );
	$news_page   = get_page_by_path( 'tin-tuc' );
	$news_cat    = get_category_by_slug( 'tin-tuc-anime' );
	$news_url    = $news_page ? get_permalink( $news_page ) : ( $news_cat ? get_category_link( $news_cat->term_id ) : home_url( '/tin-tuc/' ) );
	$contact_pg  = get_page_by_path( 'lien-he' );
	$contact_url = $contact_pg ? get_permalink( $contact_pg ) : home_url( '/lien-he/' );

	$links = array(
		array(
			'label' => 'Trang chủ',
			'url'   => home_url( '/' ),
			'on'    => is_front_page(),
		),
		array(
			'label' => 'Kho phim',
			'url'   => get_post_type_archive_link( 'anime' ),
			'on'    => is_post_type_archive( 'anime' ) || is_singular( 'anime' ) || is_tax( 'the_loai' ),
		),
		array(
			'label' => 'Góc sưu tầm',
			'url'   => $shop_url,
			'on'    => is_post_type_archive( 'san_pham' ) || is_singular( 'san_pham' ) || is_tax( 'danh_muc' ) || ( function_exists( 'is_shop' ) && ( is_shop() || is_product() || is_product_category() ) ),
		),
		array(
			'label' => 'Đơn hàng',
			'url'   => home_url( '/tra-cuu-don-hang/' ),
			'on'    => is_page( 'tra-cuu-don-hang' ),
		),
		array(
			'label' => 'Tin tức',
			'url'   => $news_url,
			'on'    => is_page( 'tin-tuc' ) || is_category( 'tin-tuc-anime' ) || is_singular( 'post' ) || ( is_home() && ! is_front_page() ),
		),
		array(
			'label' => 'Liên hệ',
			'url'   => $contact_url,
			'on'    => is_page( 'lien-he' ),
		),
		array(
			'label' => 'Zalo: 0946665705',
			'url'   => 'https://zalo.me/0946665705',
			'on'    => false,
			'ext'   => true,
			'cls'   => 'nav-zalo',
		),
	);
	echo '<nav class="nav" aria-label="Điều hướng chính"><ul>';
	foreach ( $links as $item ) {
		$cls   = trim( ( ! empty( $item['on'] ) ? 'on ' : '' ) . ( ! empty( $item['cls'] ) ? $item['cls'] : '' ) );
		$attr  = $cls ? ' class="' . esc_attr( $cls ) . '"' : '';
		$extra = ! empty( $item['ext'] ) ? ' target="_blank" rel="noopener"' : '';
		echo '<li><a' . $attr . ' href="' . esc_url( $item['url'] ) . '"' . $extra . '>' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul></nav>';
}

/* ------------------------------------------------------------------
 * Gợi ý tìm kiếm trực tiếp (AJAX)
 * ---------------------------------------------------------------- */
function neko_live_search() {
	$s = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	if ( mb_strlen( $s, 'UTF-8' ) < 2 ) {
		wp_send_json( array() );
	}
	$q   = new WP_Query(
		array(
			's'              => $s,
			'post_type'      => array( 'anime', 'product', 'san_pham', 'post' ),
			'post_status'    => 'publish',
			'posts_per_page' => 8,
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $p ) {
		$is_anime = ( 'anime' === $p->post_type );
		$wc_p     = ( 'product' === $p->post_type && function_exists( 'wc_get_product' ) ) ? wc_get_product( $p->ID ) : null;
		if ( $is_anime ) {
			$meta = count( neko_episodes( $p->ID ) ) . ' tập';
		} elseif ( 'post' === $p->post_type ) {
			$meta = 'Tin tức · ' . get_the_date( 'm/Y', $p );
		} else {
			$meta = $wc_p ? neko_price( (int) $wc_p->get_price() ) : neko_price( get_post_meta( $p->ID, '_neko_price', true ) );
		}
		$out[]    = array(
			'title' => html_entity_decode( wp_strip_all_tags( get_the_title( $p ) ), ENT_QUOTES, 'UTF-8' ),
			'url'   => get_permalink( $p ),
			'type'  => $p->post_type,
			'meta'  => $meta,
			'thumb' => (string) get_the_post_thumbnail_url( $p, 'thumbnail' ),
		);
	}
	wp_send_json( $out );
}
add_action( 'wp_ajax_neko_search', 'neko_live_search' );
add_action( 'wp_ajax_nopriv_neko_search', 'neko_live_search' );

/* ------------------------------------------------------------------
 * Tùy biến: link nhận đơn hàng và dòng chữ cuối trang
 * ---------------------------------------------------------------- */
function neko_sanitize_gsc( $val ) {
	$val = trim( (string) $val );
	if ( preg_match( '/content=["\']([^"\']+)["\']/', $val, $m ) ) {
		return sanitize_text_field( $m[1] );
	}
	return sanitize_text_field( $val );
}
function neko_customize( $wp_customize ) {
	$wp_customize->add_section( 'neko', array( 'title' => 'Neko Station', 'priority' => 30 ) );

	$wp_customize->add_setting( 'neko_order_link', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		'neko_order_link',
		array(
			'section'     => 'neko',
			'label'       => 'Link nhận đơn hàng',
			'description' => 'Ví dụ link Zalo hoặc Messenger của bạn. Khách bấm "Gửi đơn hàng" sẽ được chuyển tới đây.',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting( 'neko_footer_note', array( 'default' => 'Trang web này chỉ phục vụ cho học tập.', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'neko_footer_note',
		array(
			'section' => 'neko',
			'label'   => 'Dòng chữ cuối trang',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting( 'neko_gsc_verify', array( 'default' => '', 'sanitize_callback' => 'neko_sanitize_gsc' ) );
	$wp_customize->add_control(
		'neko_gsc_verify',
		array(
			'section'     => 'neko',
			'label'       => 'Mã xác minh Google Search Console',
			'description' => 'Dán giá trị content="..." từ thẻ meta google-site-verification của Google Search Console.',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'neko_customize' );

/* ------------------------------------------------------------------
 * Dữ liệu mẫu: tạo một lần khi kích hoạt giao diện
 * ---------------------------------------------------------------- */
function neko_seed() {
	if ( get_option( 'neko_seeded' ) ) {
		return;
	}
	if ( wp_count_posts( 'anime' )->publish > 0 || wp_count_posts( 'san_pham' )->publish > 0 ) {
		update_option( 'neko_seeded', 1 );
		return;
	}

	$anime = array(
		array( 'Kiếm Sĩ Hoa Anh Đào', 'Hành động', 12, 2026, 'Một kiếm sĩ lang thang đi qua mười hai ngôi làng để tìm lại thanh kiếm gắn với lời thề của thầy mình.' ),
		array( 'Học Viện Sao Băng', 'Học đường', 24, 2025, 'Cô học sinh năm nhất phát hiện câu lạc bộ thiên văn của trường thật ra là cổng dẫn đến những vì sao.' ),
		array( 'Thành Phố Neon 2099', 'Viễn tưởng', 13, 2026, 'Giữa thành phố không bao giờ tắt đèn, một thợ sửa robot nhận được tin nhắn từ chính mình mười năm sau.' ),
		array( 'Quán Trà Cuối Phố', 'Đời thường', 10, 2024, 'Mỗi tập là một vị khách, một loại trà và một câu chuyện nhỏ ở quán trà mở đến nửa đêm.' ),
		array( 'Rồng Biển Thức Tỉnh', 'Phiêu lưu', 16, 2025, 'Đội thuyền nhỏ ra khơi tìm con rồng biển trong truyền thuyết và phát hiện nó cũng đang tìm họ.' ),
		array( 'Mèo Đen Thám Tử', 'Trinh thám', 12, 2026, 'Chú mèo đen và cậu trợ lý giải những vụ án kỳ lạ xảy ra mỗi khi trăng tròn.' ),
	);
	// Chèn theo thứ tự ngược để bộ đầu tiên là bộ mới nhất.
	foreach ( array_reverse( $anime ) as $a ) {
		$lines = array();
		for ( $i = 1; $i <= $a[2]; $i++ ) {
			$lines[] = 'Tập ' . $i . ': ' . neko_ep_name( $i );
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'anime',
				'post_status'  => 'publish',
				'post_title'   => $a[0],
				'post_content' => $a[4],
				'post_excerpt' => $a[4],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			wp_set_object_terms( $id, $a[1], 'the_loai' );
			update_post_meta( $id, '_neko_year', $a[3] );
			update_post_meta( $id, '_neko_episodes', implode( "\n", $lines ) );
		}
		sleep( 0 );
	}

	$products = array(
		array( 'Mô hình Kiếm Sĩ Hoa Anh Đào 18cm', 1290000, 'Mô hình' ),
		array( 'Áo hoodie Neko Station', 459000, 'Quần áo' ),
		array( 'Bộ poster A3 (6 tấm)', 129000, 'Poster' ),
		array( 'Móc khóa mica Mèo Đen', 49000, 'Phụ kiện' ),
		array( 'Cốc sứ Quán Trà Cuối Phố', 99000, 'Phụ kiện' ),
		array( 'Gối ôm Mèo Đen Thám Tử', 289000, 'Khác' ),
	);
	foreach ( array_reverse( $products ) as $p ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'san_pham',
				'post_status'  => 'publish',
				'post_title'   => $p[0],
				'post_content' => 'Sản phẩm mẫu. Bạn có thể sửa tên, giá và thêm ảnh trong mục Cửa hàng của trang quản trị.',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			wp_set_object_terms( $id, $p[2], 'danh_muc' );
			update_post_meta( $id, '_neko_price', $p[1] );
		}
	}
	update_option( 'neko_seeded', 1 );
}

function neko_activate() {
	neko_register_types();
	flush_rewrite_rules();
	neko_seed();
}
add_action( 'after_switch_theme', 'neko_activate' );

/* ------------------------------------------------------------------
 * Đăng nhập / Đăng ký người dùng (AJAX)
 * ---------------------------------------------------------------- */
function neko_hide_subscriber_admin_bar( $show ) {
    if ( ! current_user_can( 'edit_posts' ) ) {
        return false;
    }
    return $show;
}
add_filter( 'show_admin_bar', 'neko_hide_subscriber_admin_bar' );

function neko_math_ip_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
	return substr( md5( $ip . '|' . wp_salt( 'auth' ) ), 0, 16 );
}

function neko_math_lock_remaining() {
	$until = (int) get_transient( 'neko_mlock_' . neko_math_ip_key() );
	$left  = $until - time();
	return $left > 0 ? $left : 0;
}

function neko_math_create() {
	$ops = array( '+', '-', '×', '÷' );
	$op  = $ops[ wp_rand( 0, 3 ) ];
	if ( '+' === $op ) {
		$a   = wp_rand( 2, 25 );
		$b   = wp_rand( 2, 25 );
		$ans = $a + $b;
	} elseif ( '-' === $op ) {
		$b   = wp_rand( 2, 18 );
		$ans = wp_rand( 2, 22 );
		$a   = $b + $ans;
	} elseif ( '×' === $op ) {
		$a   = wp_rand( 2, 9 );
		$b   = wp_rand( 2, 9 );
		$ans = $a * $b;
	} else {
		$b   = wp_rand( 2, 9 );
		$ans = wp_rand( 2, 9 );
		$a   = $b * $ans;
	}

	$token    = wp_generate_password( 20, false, false );
	$question = $a . ' ' . $op . ' ' . $b . ' = ?';
	set_transient( 'neko_mtok_' . $token, wp_hash( (string) $ans . '|' . $token ), 10 * MINUTE_IN_SECONDS );

	return array(
		'token'    => $token,
		'question' => $question,
		'locked'   => neko_math_lock_remaining(),
		'fails'    => (int) get_transient( 'neko_mfail_' . neko_math_ip_key() ),
	);
}

function neko_math_verify( $token, $input ) {
	$ip_key = neko_math_ip_key();
	$left   = neko_math_lock_remaining();
	if ( $left > 0 ) {
		$mins = (int) ceil( $left / 60 );
		return new WP_Error( 'locked', 'Bạn đã nhập sai phép tính quá 3 lần. Vui lòng thử lại sau ' . $mins . ' phút.' );
	}

	$token = preg_replace( '/[^A-Za-z0-9]/', '', (string) $token );
	$input = trim( (string) $input );
	$ok    = false;
	if ( '' !== $token && '' !== $input && preg_match( '/^-?\d+$/', $input ) ) {
		$tkey     = 'neko_mtok_' . $token;
		$expected = get_transient( $tkey );
		delete_transient( $tkey );
		if ( is_string( $expected ) && '' !== $expected && hash_equals( $expected, wp_hash( (string) ( (int) $input ) . '|' . $token ) ) ) {
			$ok = true;
		}
	}

	if ( $ok ) {
		delete_transient( 'neko_mfail_' . $ip_key );
		delete_transient( 'neko_mlock_' . $ip_key );
		return true;
	}

	$fails = (int) get_transient( 'neko_mfail_' . $ip_key ) + 1;
	set_transient( 'neko_mfail_' . $ip_key, $fails, 5 * MINUTE_IN_SECONDS );
	if ( $fails >= 3 ) {
		set_transient( 'neko_mlock_' . $ip_key, time() + 5 * MINUTE_IN_SECONDS, 5 * MINUTE_IN_SECONDS );
		return new WP_Error( 'locked', 'Bạn đã nhập sai phép tính 3/3 lần. Tạm khóa đăng nhập trong 5 phút.' );
	}
	return new WP_Error( 'wrong', 'Kết quả phép tính chưa đúng. Bạn còn ' . ( 3 - $fails ) . '/3 lần thử.' );
}

function neko_math_field_html( $context = 'modal' ) {
	$m  = neko_math_create();
	$id = 'neko-math-' . sanitize_html_class( $context );
	ob_start();
	?>
	<div class="f neko-math-wrap" data-math-box>
		<label for="<?php echo esc_attr( $id ); ?>">Phép tính xác nhận (tối đa 3 lần) *</label>
		<?php if ( $m['locked'] > 0 ) : ?>
			<p class="neko-math-lock">Bạn đã nhập sai quá 3 lần. Vui lòng thử lại sau <?php echo (int) ceil( $m['locked'] / 60 ); ?> phút.</p>
		<?php else : ?>
			<div class="neko-math-row">
				<span class="neko-math-q" aria-live="polite"><?php echo esc_html( $m['question'] ); ?></span>
				<button type="button" class="btn sm neko-math-refresh" data-act="math-refresh" aria-label="Đổi phép tính khác">↻ Đổi phép tính</button>
			</div>
			<input type="hidden" name="neko_math_token" class="neko-math-token" value="<?php echo esc_attr( $m['token'] ); ?>">
			<input id="<?php echo esc_attr( $id ); ?>" name="neko_math_ans" class="neko-math-input" type="number" inputmode="numeric" required autocomplete="off" placeholder="Nhập kết quả phép tính">
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

function neko_ajax_math_refresh() {
	wp_send_json_success( neko_math_create() );
}
add_action( 'wp_ajax_neko_math_refresh', 'neko_ajax_math_refresh' );
add_action( 'wp_ajax_nopriv_neko_math_refresh', 'neko_ajax_math_refresh' );

add_action( 'login_form', function () { echo neko_math_field_html( 'wplogin' ); } );
add_action( 'woocommerce_login_form', function () { echo neko_math_field_html( 'wc' ); } );

add_action( 'login_enqueue_scripts', function () {
	?>
	<style>
		.neko-math-wrap{margin-bottom:16px}
		.neko-math-wrap label{display:block;margin-bottom:6px;font-size:14px}
		.neko-math-row{display:flex;gap:8px;align-items:center;margin-bottom:8px}
		.neko-math-q{display:inline-flex;align-items:center;justify-content:center;padding:8px 14px;border-radius:6px;background:#17132b;color:#5ee7ff;font-family:monospace;font-size:18px;font-weight:800;letter-spacing:.05em}
		.neko-math-refresh{cursor:pointer;padding:8px 10px;border-radius:4px;border:1px solid #8c8f94;background:#f6f7f7;color:#1d2327;font-size:13px}
		.neko-math-input{width:100%;font-weight:700}
		.neko-math-lock{color:#d63638;font-weight:600;margin:4px 0}
	</style>
	<script>
	document.addEventListener('click',function(e){
		var b=e.target.closest('[data-act="math-refresh"]');
		if(!b)return;
		var box=b.closest('[data-math-box]');
		if(!box)return;
		b.disabled=true;
		fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>?action=neko_math_refresh')
			.then(function(r){return r.json();})
			.then(function(res){
				if(res&&res.success&&res.data&&!res.data.locked){
					var q=box.querySelector('.neko-math-q'),tok=box.querySelector('.neko-math-token'),inp=box.querySelector('.neko-math-input');
					if(q)q.textContent=res.data.question;
					if(tok)tok.value=res.data.token;
					if(inp){inp.value='';inp.focus();}
				}
			})
			.finally(function(){b.disabled=false;});
	});
	</script>
	<?php
} );

add_filter( 'authenticate', function ( $user ) {
	if ( ! empty( $GLOBALS['neko_math_verified'] ) || defined( 'REST_REQUEST' ) || defined( 'XMLRPC_REQUEST' ) || wp_doing_cron() ) {
		return $user;
	}
	$is_web = ( isset( $_POST['wp-submit'] ) && isset( $_POST['log'] ) ) || isset( $_POST['woocommerce-login-nonce'] );
	if ( ! $is_web ) {
		return $user;
	}
	$token = isset( $_POST['neko_math_token'] ) ? wp_unslash( $_POST['neko_math_token'] ) : '';
	$ans   = isset( $_POST['neko_math_ans'] ) ? wp_unslash( $_POST['neko_math_ans'] ) : '';
	$check = neko_math_verify( $token, $ans );
	if ( is_wp_error( $check ) ) {
		return $check;
	}
	return $user;
}, 30 );

function neko_ajax_login() {
    check_ajax_referer( 'neko_auth', 'nonce' );

    $log      = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
    $pwd      = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
    $remember = ! empty( $_POST['remember'] );
    $token    = isset( $_POST['neko_math_token'] ) ? wp_unslash( $_POST['neko_math_token'] ) : '';
    $ans      = isset( $_POST['neko_math_ans'] ) ? wp_unslash( $_POST['neko_math_ans'] ) : '';

    if ( '' === $log || '' === $pwd ) {
        wp_send_json_error( array( 'message' => 'Vui lòng nhập tên đăng nhập/email và mật khẩu.' ) );
    }

    $check = neko_math_verify( $token, $ans );
    if ( is_wp_error( $check ) ) {
        wp_send_json_error(
            array(
                'message' => $check->get_error_message(),
                'newMath' => neko_math_create(),
            )
        );
    }

    $GLOBALS['neko_math_verified'] = true;
    $user = wp_signon(
        array(
            'user_login'    => $log,
            'user_password' => $pwd,
            'remember'      => $remember,
        ),
        is_ssl()
    );
    unset( $GLOBALS['neko_math_verified'] );

    if ( is_wp_error( $user ) ) {
        wp_send_json_error(
            array(
                'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.',
                'newMath' => neko_math_create(),
            )
        );
    }

    wp_set_current_user( $user->ID );
    wp_send_json_success( array( 'message' => 'Đăng nhập thành công!' ) );
}
add_action( 'wp_ajax_nopriv_neko_login', 'neko_ajax_login' );
add_action( 'wp_ajax_neko_login', 'neko_ajax_login' );

function neko_ajax_register() {
    check_ajax_referer( 'neko_auth', 'nonce' );

    if ( ! get_option( 'users_can_register' ) ) {
        wp_send_json_error( array( 'message' => 'Hiện trang web chưa mở đăng ký tài khoản.' ) );
    }

    $login   = isset( $_POST['user_login'] ) ? sanitize_user( wp_unslash( $_POST['user_login'] ), true ) : '';
    $email   = isset( $_POST['user_email'] ) ? sanitize_email( wp_unslash( $_POST['user_email'] ) ) : '';
    $display = isset( $_POST['display_name'] ) ? sanitize_text_field( wp_unslash( $_POST['display_name'] ) ) : '';
    $pass    = isset( $_POST['user_pass'] ) ? (string) wp_unslash( $_POST['user_pass'] ) : '';
    $pass2   = isset( $_POST['user_pass2'] ) ? (string) wp_unslash( $_POST['user_pass2'] ) : '';

    if ( '' === $login || ! validate_username( $login ) ) {
        wp_send_json_error( array( 'message' => 'Tên đăng nhập không hợp lệ.' ) );
    }
    if ( username_exists( $login ) ) {
        wp_send_json_error( array( 'message' => 'Tên đăng nhập này đã có người sử dụng.' ) );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Email không hợp lệ.' ) );
    }
    if ( email_exists( $email ) ) {
        wp_send_json_error( array( 'message' => 'Email này đã được đăng ký trước đó.' ) );
    }
    if ( strlen( $pass ) < 6 ) {
        wp_send_json_error( array( 'message' => 'Mật khẩu cần tối thiểu 6 ký tự.' ) );
    }
    if ( $pass !== $pass2 ) {
        wp_send_json_error( array( 'message' => 'Mật khẩu nhập lại không khớp.' ) );
    }

    $uid = wp_insert_user(
        array(
            'user_login'   => $login,
            'user_email'   => $email,
            'user_pass'    => $pass,
            'display_name' => $display ? $display : $login,
            'role'         => get_option( 'default_role', 'subscriber' ),
        )
    );

    if ( is_wp_error( $uid ) ) {
        wp_send_json_error( array( 'message' => wp_strip_all_tags( $uid->get_error_message() ) ) );
    }

    wp_set_current_user( $uid );
    wp_set_auth_cookie( $uid, true, is_ssl() );
    wp_send_json_success( array( 'message' => 'Đăng ký tài khoản thành công!' ) );
}
add_action( 'wp_ajax_nopriv_neko_register', 'neko_ajax_register' );

/* ------------------------------------------------------------------
 * Đơn hàng, trang Đặt hàng [neko_checkout] & gửi thông báo Gmail
 * ---------------------------------------------------------------- */
function neko_register_order_type() {
    register_post_type(
        'don_hang',
        array(
            'labels' => array(
                'name'          => 'Đơn hàng',
                'singular_name' => 'Đơn hàng',
                'all_items'     => 'Tất cả đơn hàng',
                'edit_item'     => 'Chi tiết đơn hàng',
                'menu_name'     => 'Đơn hàng',
            ),
            'public'        => false,
            'show_ui'       => true,
            'menu_icon'     => 'dashicons-clipboard',
            'menu_position' => 7,
            'supports'      => array( 'title', 'editor' ),
        )
    );
}
add_action( 'init', 'neko_register_order_type' );

function neko_available_coupons_html() {
	if ( ! post_type_exists( 'shop_coupon' ) ) {
		return '';
	}
	$coupons = get_posts(
		array(
			'post_type'      => 'shop_coupon',
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			'orderby'        => 'date',
			'order'          => 'ASC',
		)
	);
	if ( empty( $coupons ) ) {
		return '';
	}
	ob_start();
	?>
	<div class="coupon-bar" aria-label="Mã giảm giá hiện có">
		<div class="coupon-bar-h">
			<strong>Mã giảm giá hiện có</strong>
			<span>Bấm vào mã để sao chép và áp dụng khi thanh toán</span>
		</div>
		<div class="coupon-pills">
			<?php
			foreach ( $coupons as $cp ) :
				$code = strtoupper( $cp->post_title );
				$desc = $cp->post_excerpt ? $cp->post_excerpt : '';
				if ( '' === $desc && class_exists( 'WC_Coupon' ) ) {
					$wc_c = new WC_Coupon( $code );
					$amt  = (float) $wc_c->get_amount();
					$desc = ( 'percent' === $wc_c->get_discount_type() ) ? 'Giảm ' . $amt . '%' : 'Giảm ' . neko_price( $amt );
				}
				?>
				<button type="button" class="coupon-pill" data-act="copy-coupon" data-code="<?php echo esc_attr( $code ); ?>" title="Bấm để sao chép mã <?php echo esc_attr( $code ); ?>">
					<b><?php echo esc_html( $code ); ?></b>
					<?php if ( $desc ) : ?><small><?php echo esc_html( $desc ); ?></small><?php endif; ?>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function neko_wc_coupon_banner( $content ) {
	if ( ! is_admin() && in_the_loop() && is_main_query() && function_exists( 'is_cart' ) && is_cart() ) {
		$banner = neko_available_coupons_html();
		if ( $banner ) {
			return $banner . $content;
		}
	}
	return $content;
}
add_filter( 'the_content', 'neko_wc_coupon_banner', 5 );

function neko_evaluate_coupon( $code, $subtotal ) {
	$code     = strtoupper( trim( sanitize_text_field( (string) $code ) ) );
	$subtotal = max( 0, (int) $subtotal );
	if ( '' === $code ) {
		return new WP_Error( 'empty', 'Vui lòng nhập mã giảm giá.' );
	}
	if ( class_exists( 'WC_Coupon' ) ) {
		$coupon = new WC_Coupon( $code );
		if ( ! $coupon->get_id() || 'publish' !== get_post_status( $coupon->get_id() ) ) {
			return new WP_Error( 'not_found', 'Mã giảm giá không tồn tại hoặc đã ngừng áp dụng.' );
		}
		$expires = $coupon->get_date_expires();
		if ( $expires && $expires->getTimestamp() < time() ) {
			return new WP_Error( 'expired', 'Mã giảm giá đã hết hạn.' );
		}
		$limit = (int) $coupon->get_usage_limit();
		if ( $limit > 0 && (int) $coupon->get_usage_count() >= $limit ) {
			return new WP_Error( 'limit', 'Mã giảm giá đã hết lượt sử dụng.' );
		}
		$min = (float) $coupon->get_minimum_amount();
		if ( $min > 0 && $subtotal < $min ) {
			return new WP_Error( 'min_spend', 'Đơn hàng cần tối thiểu ' . neko_price( $min ) . ' để dùng mã ' . $code . '.' );
		}
		$max = (float) $coupon->get_maximum_amount();
		if ( $max > 0 && $subtotal > $max ) {
			return new WP_Error( 'max_spend', 'Mã ' . $code . ' chỉ áp dụng cho đơn tối đa ' . neko_price( $max ) . '.' );
		}
		$type   = $coupon->get_discount_type();
		$amount = (float) $coupon->get_amount();
		if ( 'percent' === $type ) {
			$discount = (int) round( $subtotal * ( $amount / 100 ) );
		} else {
			$discount = (int) round( $amount );
		}
		$discount = min( $subtotal, max( 0, $discount ) );
		return array(
			'code'     => $code,
			'discount' => $discount,
			'total'    => max( 0, $subtotal - $discount ),
			'label'    => 'percent' === $type ? 'Giảm ' . $amount . '%' : 'Giảm ' . neko_price( $amount ),
		);
	}
	return new WP_Error( 'unavailable', 'Hệ thống mã giảm giá chưa sẵn sàng.' );
}

function neko_ajax_apply_coupon() {
	check_ajax_referer( 'neko_coupon', 'nonce' );
	$code     = isset( $_POST['code'] ) ? wp_unslash( $_POST['code'] ) : '';
	$subtotal = isset( $_POST['subtotal'] ) ? absint( $_POST['subtotal'] ) : 0;
	$res      = neko_evaluate_coupon( $code, $subtotal );
	if ( is_wp_error( $res ) ) {
		wp_send_json_error( array( 'message' => $res->get_error_message() ) );
	}
	wp_send_json_success( $res );
}
add_action( 'wp_ajax_neko_apply_coupon', 'neko_ajax_apply_coupon' );
add_action( 'wp_ajax_nopriv_neko_apply_coupon', 'neko_ajax_apply_coupon' );

function neko_checkout_shortcode() {
    $u = is_user_logged_in() ? wp_get_current_user() : null;
    $default_name  = $u ? ( $u->display_name ? $u->display_name : $u->user_login ) : '';
    $default_email = $u ? $u->user_email : '';
    $shop_url      = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : get_post_type_archive_link( 'san_pham' );
    ob_start();
    ?>
    <div id="neko-checkout-page">
        <?php echo neko_available_coupons_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <div class="co-card" id="neko-checkout-empty" hidden>
            <p style="margin:0 0 14px;color:var(--muted)">Giỏ hàng của bạn đang trống.</p>
            <a class="btn primary" href="<?php echo esc_url( $shop_url ); ?>">Quay lại Cửa hàng</a>
        </div>

        <div id="neko-checkout-wrap" hidden>
            <div class="co-card">
                <h2>Sản phẩm đã chọn</h2>
                <div id="neko-checkout-items"></div>
                <div class="co-coupon-box">
                    <label for="neko-coupon-code" class="lab" style="display:block;font-size:13px;font-weight:700;color:var(--muted);margin-bottom:6px">Mã giảm giá</label>
                    <div class="co-coupon-row">
                        <input id="neko-coupon-code" type="text" placeholder="Nhập mã giảm giá (VD: NEKO10)" autocomplete="off">
                        <button type="button" class="btn" id="neko-coupon-apply">Áp dụng</button>
                        <button type="button" class="btn danger" id="neko-coupon-remove" hidden>Gỡ mã</button>
                    </div>
                    <div class="auth-msg" id="neko-coupon-msg" style="margin-top:10px;margin-bottom:0" hidden></div>
                </div>
                <div class="co-total"><span>Tạm tính</span><strong id="neko-checkout-total">0 ₫</strong></div>
                <div class="co-discount" id="neko-checkout-discount-row" hidden><span>Giảm giá (<b id="neko-checkout-coupon-label"></b>)</span><strong id="neko-checkout-discount">-0 ₫</strong></div>
                <div class="co-total co-final"><span>Tổng thanh toán</span><strong id="neko-checkout-final">0 ₫</strong></div>
            </div>

            <div class="co-card">
                <h2>Thông tin nhận hàng</h2>
                <div class="auth-msg" id="neko-checkout-msg" hidden></div>
                <form id="neko-checkout-form">
                    <input type="hidden" name="coupon_code" id="neko-coupon-hidden" value="">
                    <div class="f">
                        <label for="co-name">Tên người nhận *</label>
                        <input id="co-name" name="recipient_name" type="text" required value="<?php echo esc_attr( $default_name ); ?>" placeholder="Nhập họ tên người nhận">
                    </div>
                    <div class="f">
                        <label for="co-address">Địa chỉ nhà *</label>
                        <textarea id="co-address" name="shipping_address" required placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"></textarea>
                    </div>
                    <div class="f">
                        <label for="co-email">Gmail người mua *</label>
                        <input id="co-email" name="buyer_email" type="email" required value="<?php echo esc_attr( $default_email ); ?>" placeholder="example@gmail.com">
                    </div>
                    <div class="f">
                        <label for="co-note">Ghi chú (không bắt buộc)</label>
                        <input id="co-note" name="order_note" type="text" placeholder="Số điện thoại hoặc ghi chú giao hàng">
                    </div>
                    <div class="mact">
                        <a class="btn" href="<?php echo esc_url( $shop_url ); ?>">Thêm sản phẩm</a>
                        <button type="submit" class="btn primary" id="co-submit">Xác nhận đặt hàng</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="co-card co-ok" id="neko-checkout-success" hidden>
            <h2>Đặt hàng thành công!</h2>
            <p id="co-success-text"></p>
            <div class="auth-info" id="co-success-summary"></div>
            <div class="mact">
                <a class="btn primary" href="<?php echo esc_url( $shop_url ); ?>">Tiếp tục mua sắm</a>
                <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'neko_checkout', 'neko_checkout_shortcode' );

function neko_submit_order() {
    check_ajax_referer( 'neko_order', 'nonce' );

    $name        = isset( $_POST['recipient_name'] ) ? sanitize_text_field( wp_unslash( $_POST['recipient_name'] ) ) : '';
    $address     = isset( $_POST['shipping_address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['shipping_address'] ) ) : '';
    $email       = isset( $_POST['buyer_email'] ) ? sanitize_email( wp_unslash( $_POST['buyer_email'] ) ) : '';
    $note        = isset( $_POST['order_note'] ) ? sanitize_text_field( wp_unslash( $_POST['order_note'] ) ) : '';
    $coupon_code = isset( $_POST['coupon_code'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) : '';
    $raw_it      = isset( $_POST['items'] ) ? json_decode( wp_unslash( $_POST['items'] ), true ) : array();

    if ( '' === $name || '' === $address || ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Vui lòng nhập đầy đủ Tên người nhận, Địa chỉ nhà và Gmail hợp lệ.' ) );
    }
    if ( ! is_array( $raw_it ) || empty( $raw_it ) ) {
        wp_send_json_error( array( 'message' => 'Giỏ hàng đang trống.' ) );
    }

    $lines = array();
    $total = 0;
    foreach ( $raw_it as $it ) {
        $pid = isset( $it['id'] ) ? absint( $it['id'] ) : 0;
        $qty = isset( $it['q'] ) ? max( 1, absint( $it['q'] ) ) : 1;
        $p   = $pid ? get_post( $pid ) : null;
        if ( $p && 'san_pham' === $p->post_type && 'publish' === $p->post_status ) {
            $title = html_entity_decode( wp_strip_all_tags( get_the_title( $p ) ), ENT_QUOTES, 'UTF-8' );
            $price = (int) get_post_meta( $pid, '_neko_price', true );
        } else {
            $title = isset( $it['n'] ) ? sanitize_text_field( $it['n'] ) : '';
            $price = isset( $it['p'] ) ? absint( $it['p'] ) : 0;
        }
        if ( '' === $title ) {
            continue;
        }
        $sub     = $price * $qty;
        $total  += $sub;
        $lines[] = '- ' . $title . ' x ' . $qty . ' = ' . neko_price( $sub );
    }

    if ( empty( $lines ) ) {
        wp_send_json_error( array( 'message' => 'Không tìm thấy sản phẩm hợp lệ trong giỏ hàng.' ) );
    }

    $discount     = 0;
    $final_total  = $total;
    $applied_code = '';
    if ( '' !== $coupon_code ) {
        $c_res = neko_evaluate_coupon( $coupon_code, $total );
        if ( is_wp_error( $c_res ) ) {
            wp_send_json_error( array( 'message' => $c_res->get_error_message() ) );
        }
        $discount     = (int) $c_res['discount'];
        $final_total  = (int) $c_res['total'];
        $applied_code = $c_res['code'];
    }

    $body = "Thông tin đơn hàng mới:
"
        . "Tên người nhận: $name
"
        . "Địa chỉ nhà: $address
"
        . "Gmail người mua: $email
"
        . ( $note ? "Ghi chú: $note
" : '' )
        . "
Sản phẩm:
" . implode( "
", $lines ) . "

"
        . "Tạm tính: " . neko_price( $total ) . "
"
        . ( $applied_code ? "Mã giảm giá ($applied_code): -" . neko_price( $discount ) . "
" : '' )
        . "Tổng thanh toán: " . neko_price( $final_total );

    $order_id = wp_insert_post(
        array(
            'post_type'    => 'don_hang',
            'post_status'  => 'publish',
            'post_title'   => 'Đơn hàng - ' . $name . ' (' . wp_date( 'd/m/Y H:i' ) . ')',
            'post_content' => $body,
        )
    );
    if ( $order_id && ! is_wp_error( $order_id ) ) {
        update_post_meta( $order_id, '_neko_recipient', $name );
        update_post_meta( $order_id, '_neko_address', $address );
        update_post_meta( $order_id, '_neko_email', $email );
        update_post_meta( $order_id, '_neko_coupon', $applied_code );
        update_post_meta( $order_id, '_neko_discount', $discount );
        update_post_meta( $order_id, '_neko_total', $final_total );
    }

    $mail_err = '';
    $capture  = function ( $wp_err ) use ( &$mail_err ) {
        if ( is_wp_error( $wp_err ) ) {
            $mail_err = $wp_err->get_error_message();
        }
    };
    add_action( 'wp_mail_failed', $capture );

    $admin_email = get_option( 'admin_email' );
    $subject     = '[' . get_bloginfo( 'name' ) . '] Đơn hàng mới #' . (int) $order_id . ' - ' . $name;
    $headers     = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );
    $mail_ok = wp_mail( $admin_email, $subject, $body, $headers );
    remove_action( 'wp_mail_failed', $capture );

    wp_send_json_success(
        array(
            'orderId'   => (int) $order_id,
            'mailSent'  => (bool) $mail_ok,
            'mailError' => $mail_err,
            'adminMail' => $admin_email,
            'summary'   => $body,
        )
    );
}
add_action( 'wp_ajax_neko_submit_order', 'neko_submit_order' );
add_action( 'wp_ajax_nopriv_neko_submit_order', 'neko_submit_order' );

/* ------------------------------------------------------------------
 * Tích hợp giao diện WooCommerce với Neko Station
 * ---------------------------------------------------------------- */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', function () { echo '<div class="wc-wrap">'; }, 10 );
add_action( 'woocommerce_after_main_content', function () { echo '</div>'; }, 10 );

add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	$fragments['#cartN'] = '<b id="cartN">' . $count . '</b>';
	return $fragments;
} );

/* ------------------------------------------------------------------
 * Tin tức Anime [neko_news] (Tháng 1 - 12)
 * ---------------------------------------------------------------- */
function neko_render_news_section( $base_url = '' ) {
	if ( '' === $base_url ) {
		$pg       = get_page_by_path( 'tin-tuc' );
		$base_url = $pg ? get_permalink( $pg ) : home_url( '/tin-tuc/' );
	}
	$cat    = get_category_by_slug( 'tin-tuc-anime' );
	$cat_id = $cat ? (int) $cat->term_id : 0;
	$month  = isset( $_GET['thang'] ) ? absint( $_GET['thang'] ) : 0;
	if ( $month < 1 || $month > 12 ) {
		$month = 0;
	}

	$all_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'no_found_rows'  => true,
	);
	if ( $cat_id ) {
		$all_args['cat'] = $cat_id;
	}
	$all_q  = new WP_Query( $all_args );
	$counts = array_fill( 1, 12, 0 );
	$total  = 0;
	foreach ( $all_q->posts as $np ) {
		++$total;
		$m = (int) get_the_date( 'n', $np );
		if ( isset( $counts[ $m ] ) ) {
			++$counts[ $m ];
		}
	}

	$q_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $cat_id ) {
		$q_args['cat'] = $cat_id;
	}
	if ( $month ) {
		$q_args['monthnum'] = $month;
	}
	$news_q = new WP_Query( $q_args );

	ob_start();
	?>
	<div class="page-h">
		<div>
			<p class="eyebrow">Cập nhật cả năm 2026</p>
			<h1>Tin tức Anime (Tháng 1 – 12)</h1>
			<p>Tổng hợp <?php echo (int) $total; ?> bài viết tin tức anime nổi bật xuyên suốt 12 tháng trong năm.</p>
		</div>
	</div>

	<div class="chips" role="navigation" aria-label="Lọc tin tức theo tháng">
		<a class="chip<?php echo 0 === $month ? ' on' : ''; ?>" href="<?php echo esc_url( $base_url ); ?>">Tất cả (<?php echo (int) $total; ?>)</a>
		<?php for ( $m = 1; $m <= 12; $m++ ) : ?>
			<a class="chip<?php echo $m === $month ? ' on' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'thang', $m, $base_url ) ); ?>">Tháng <?php echo (int) $m; ?> (<?php echo (int) $counts[ $m ]; ?>)</a>
		<?php endfor; ?>
	</div>

	<?php if ( $news_q->have_posts() ) : ?>
		<div class="grid news-grid">
			<?php
			while ( $news_q->have_posts() ) :
				$news_q->the_post();
				$pid = get_the_ID();
				?>
				<article class="card news-card">
					<a class="cover tall" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
						<?php echo neko_cover( $pid, 'neko-poster' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="badge alt">Tháng <?php echo esc_html( get_the_date( 'n/Y' ) ); ?></span>
					</a>
					<div class="cmeta">
						<p class="news-meta"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="news-exc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
					</div>
					<div class="acts">
						<a class="btn sm grow" href="<?php the_permalink(); ?>">Đọc bài →</a>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php else : ?>
		<div class="empty">Chưa có bài viết nào trong tháng <?php echo (int) $month; ?>.</div>
	<?php endif; ?>
	<?php
	return ob_get_clean();
}

function neko_news_shortcode() {
	return neko_render_news_section();
}
add_shortcode( 'neko_news', 'neko_news_shortcode' );

/* ------------------------------------------------------------------
 * Liên hệ khách hàng [neko_contact] & Zalo 0946665705
 * ---------------------------------------------------------------- */
function neko_register_contact_type() {
	register_post_type(
		'lien_he_khach',
		array(
			'labels'        => array(
				'name'          => 'Liên hệ KH',
				'singular_name' => 'Liên hệ KH',
				'all_items'     => 'Tất cả liên hệ',
				'edit_item'     => 'Chi tiết liên hệ',
				'menu_name'     => 'Liên hệ KH',
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-format-chat',
			'menu_position' => 8,
			'supports'      => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'neko_register_contact_type' );

function neko_contact_shortcode() {
	ob_start();
	?>
	<div class="page-h" style="margin-bottom:22px">
		<div>
			<p class="eyebrow">Chăm sóc khách hàng</p>
			<h1>Liên hệ khách hàng</h1>
			<p>Hỗ trợ đặt mua manga, mô hình, tư vấn đơn hàng và tiếp nhận yêu cầu thêm anime mới.</p>
		</div>
	</div>

	<div class="contact-grid">
		<div class="co-card zalo-box">
			<p class="eyebrow">Kết nối trực tiếp</p>
			<h2>Zalo hỗ trợ: 0946665705</h2>
			<p class="auth-sub" style="margin-bottom:16px">Nhắn tin Zalo hoặc gọi trực tiếp để được phản hồi nhanh nhất về đơn hàng, giá sản phẩm và lịch cập nhật anime.</p>
			<div class="zalo-actions">
				<a class="btn primary" href="https://zalo.me/0946665705" target="_blank" rel="noopener">Nhắn Zalo ngay</a>
				<a class="btn" href="tel:0946665705">Gọi 0946665705</a>
				<button type="button" class="btn" data-act="copy-zalo">Sao chép số Zalo</button>
			</div>
			<div class="auth-info" style="margin-top:18px;margin-bottom:0">
				<p><strong>Thông tin hỗ trợ</strong></p>
				<p class="auth-sub">Zalo / Hotline: 0946665705</p>
				<p class="auth-sub">Thời gian phản hồi: 08:00 – 22:00 hằng ngày</p>
			</div>
		</div>

		<div class="co-card">
			<h2>Gửi tin nhắn cho chúng tôi</h2>
			<div class="auth-msg" id="neko-contact-msg" hidden></div>
			<form id="neko-contact-form">
				<div class="f">
					<label for="ct-name">Họ tên của bạn *</label>
					<input id="ct-name" name="customer_name" type="text" required value="" autocomplete="off" placeholder="Nhập họ tên">
				</div>
				<div class="two">
					<div class="f">
						<label for="ct-phone">Số điện thoại / Zalo *</label>
						<input id="ct-phone" name="customer_phone" type="tel" required placeholder="VD: 09xxxxxxxx">
					</div>
					<div class="f">
						<label for="ct-email">Email (không bắt buộc)</label>
						<input id="ct-email" name="customer_email" type="email" value="" autocomplete="off" placeholder="example@gmail.com">
					</div>
				</div>
				<div class="f">
					<label for="ct-topic">Nội dung cần hỗ trợ</label>
					<select id="ct-topic" name="customer_topic">
						<option value="Tư vấn sản phẩm / Đơn hàng">Tư vấn sản phẩm / Đơn hàng</option>
						<option value="Yêu cầu thêm anime mới">Yêu cầu thêm anime mới</option>
						<option value="Báo lỗi phát video">Báo lỗi phát video</option>
						<option value="Góp ý & Hỗ trợ khác">Góp ý &amp; Hỗ trợ khác</option>
					</select>
				</div>
				<div class="f">
					<label for="ct-msg">Lời nhắn *</label>
					<textarea id="ct-msg" name="customer_message" required placeholder="Nhập nội dung bạn cần hỗ trợ..."></textarea>
				</div>
				<div class="mact">
					<a class="btn" href="https://zalo.me/0946665705" target="_blank" rel="noopener">Mở Zalo 0946665705</a>
					<button type="submit" class="btn primary" id="ct-submit">Gửi liên hệ</button>
				</div>
			</form>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'neko_contact', 'neko_contact_shortcode' );

function neko_submit_contact() {
	check_ajax_referer( 'neko_contact', 'nonce' );

	$name  = isset( $_POST['customer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_name'] ) ) : '';
	$phone = isset( $_POST['customer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_phone'] ) ) : '';
	$email = isset( $_POST['customer_email'] ) ? sanitize_email( wp_unslash( $_POST['customer_email'] ) ) : '';
	$topic = isset( $_POST['customer_topic'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_topic'] ) ) : 'Hỗ trợ';
	$msg   = isset( $_POST['customer_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['customer_message'] ) ) : '';

	if ( '' === $name || '' === $phone || '' === $msg ) {
		wp_send_json_error( array( 'message' => 'Vui lòng nhập đầy đủ Họ tên, Số điện thoại/Zalo và Lời nhắn.' ) );
	}

	$body = "Khách hàng liên hệ mới:\n"
		. "Họ tên: $name\n"
		. "SĐT / Zalo: $phone\n"
		. ( $email ? "Email: $email\n" : '' )
		. "Chủ đề: $topic\n\n"
		. "Lời nhắn:\n$msg";

	$cid = wp_insert_post(
		array(
			'post_type'    => 'lien_he_khach',
			'post_status'  => 'publish',
			'post_title'   => $topic . ' - ' . $name . ' (' . $phone . ')',
			'post_content' => $body,
		)
	);

	$admin_email = get_option( 'admin_email' );
	$subject     = '[' . get_bloginfo( 'name' ) . '] Liên hệ khách hàng: ' . $name;
	$headers     = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	@wp_mail( $admin_email, $subject, $body, $headers );

	wp_send_json_success(
		array(
			'id'      => (int) $cid,
			'message' => 'Đã gửi liên hệ thành công! Bạn cũng có thể nhắn trực tiếp Zalo 0946665705 để được phản hồi ngay.',
		)
	);
}
add_action( 'wp_ajax_neko_submit_contact', 'neko_submit_contact' );
add_action( 'wp_ajax_nopriv_neko_submit_contact', 'neko_submit_contact' );

/* ------------------------------------------------------------------
 * Align WPvivid daily backup schedule to 00:00:00 Asia/Ho_Chi_Minh
 * ---------------------------------------------------------------- */
if ( ! function_exists( 'neko_align_wpvivid_schedule_to_vietnam_midnight' ) ) {
	function neko_align_wpvivid_schedule_to_vietnam_midnight() {
		if ( ! function_exists( 'wp_get_scheduled_event' ) ) {
			return;
		}
		$event = wp_get_scheduled_event( 'wpvivid_main_schedule_event' );
		if ( ! $event || empty( $event->timestamp ) ) {
			return;
		}
		$tz = new DateTimeZone( 'Asia/Ho_Chi_Minh' );
		if ( wp_date( 'H:i:s', (int) $event->timestamp, $tz ) === '00:00:00' ) {
			return;
		}
		$next = new DateTimeImmutable( 'tomorrow 00:00:00', $tz );
		$args = is_array( $event->args ) ? $event->args : array();
		$rec  = ! empty( $event->schedule ) ? $event->schedule : 'wpvivid_daily';
		wp_unschedule_event( (int) $event->timestamp, 'wpvivid_main_schedule_event', $args );
		wp_schedule_event( $next->getTimestamp(), $rec, 'wpvivid_main_schedule_event', $args );
	}
	add_action( 'init', 'neko_align_wpvivid_schedule_to_vietnam_midnight', 20 );
}

/* ------------------------------------------------------------------
 * SEO cơ bản: Meta description, Canonical, OpenGraph, JSON-LD WebSite
 * ---------------------------------------------------------------- */
function neko_seo_head() {
	if ( is_admin() ) {
		return;
	}
	$gsc = trim( (string) get_theme_mod( 'neko_gsc_verify', '' ) );
	if ( '' !== $gsc ) {
		if ( preg_match( '/content=["\']([^"\']+)["\']/', $gsc, $m ) ) {
			$gsc = $m[1];
		}
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . '">' . "\n";
	}

	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$home      = home_url( '/' );
	$title     = wp_get_document_title();
	$desc      = 'AnimeList (animelist.id.vn) — Website xem anime trực tuyến, cập nhật tin tức anime 12 tháng và cửa hàng Góc sưu tầm manga, phụ kiện Neko Station.';
	$url       = $home;

	if ( is_singular() ) {
		$p   = get_queried_object();
		$url = get_permalink( $p );
		if ( $p && has_excerpt( $p ) ) {
			$desc = wp_strip_all_tags( get_the_excerpt( $p ) );
		} elseif ( $p && ! empty( $p->post_content ) ) {
			$desc = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ), 28, '...' );
		}
	} elseif ( is_post_type_archive( 'anime' ) ) {
		$url  = get_post_type_archive_link( 'anime' );
		$desc = 'Kho phim anime trực tuyến tại AnimeList (animelist.id.vn) — xem tập mới nhất, chuyển tập mượt mà và lưu tiến độ.';
	} elseif ( is_category() || is_tax() ) {
		$term = get_queried_object();
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			$url = $link;
		}
		if ( $term && ! empty( $term->description ) ) {
			$desc = wp_strip_all_tags( $term->description );
		}
	}

	$desc = preg_replace( '/\s+/', ' ', trim( (string) $desc ) );
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:locale" content="vi_VN">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="https://animelist.id.vn/wp-content/uploads/2026/12/animelist-site-icon.png">' . "\n";

	if ( is_front_page() ) {
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'name'            => $site_name,
			'alternateName'   => array( 'animelist.id.vn', 'AnimeList Neko Station', 'Neko Station' ),
			'url'             => $home,
			'description'     => $desc,
			'inLanguage'      => 'vi-VN',
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => $home . '?s={search_term_string}',
				'query-input' => 'required name=search_term_string',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'neko_seo_head', 2 );

add_action( 'wpseo_add_opengraph_images', function ( $object ) {
	if ( ! $object->has_images() ) {
		$object->add_image( 'https://animelist.id.vn/wp-content/uploads/2026/12/animelist-site-icon.png' );
	}
} );

/* ------------------------------------------------------------------
 * Tối ưu tốc độ tải trang chủ (Preconnect, Async Font, LCP, Dequeue)
 * ---------------------------------------------------------------- */
remove_action( 'wp_head', 'rel_canonical' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

function neko_perf_head() {
	if ( is_admin() ) {
		return;
	}
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	if ( is_front_page() ) {
		$first = get_posts(
			array(
				'post_type'      => 'anime',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! empty( $first ) ) {
			$src = get_the_post_thumbnail_url( $first[0], 'neko-poster' );
			if ( $src ) {
				echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high">' . "\n";
			}
		}
	}
}
add_action( 'wp_head', 'neko_perf_head', 0 );

function neko_async_fonts( $html, $handle ) {
	if ( 'neko-fonts' === $handle ) {
		return str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $html ) . '<noscript>' . $html . '</noscript>';
	}
	return $html;
}
add_filter( 'style_loader_tag', 'neko_async_fonts', 10, 2 );

function neko_front_perf_dequeue() {
	if ( is_admin() || ! is_front_page() ) {
		return;
	}
	$styles = array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general', 'woocommerce-inline', 'wc-blocks-style', 'wc-blocks-packages-style', 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' );
	foreach ( $styles as $h ) {
		wp_dequeue_style( $h );
	}
	$scripts = array( 'wc-add-to-cart', 'wc-cart-fragments', 'woocommerce', 'sourcebuster-js', 'wc-order-attribution', 'jquery-blockui', 'js-cookie', 'wc-add-to-cart-variation' );
	foreach ( $scripts as $s ) {
		wp_dequeue_script( $s );
	}
	if ( ! is_user_logged_in() ) {
		wp_deregister_script( 'jquery' );
		wp_deregister_script( 'jquery-core' );
		wp_deregister_script( 'jquery-migrate' );
	}
}
add_action( 'wp_enqueue_scripts', 'neko_front_perf_dequeue', 100 );

add_action( 'woocommerce_thankyou_bacs', function ( $order_id ) {
	echo '<div class="neko-qr-pay neko-qr-thankyou"><p><strong>Quét mã QR để hoàn tất thanh toán đơn #' . (int) $order_id . '</strong></p><img src="https://animelist.id.vn/wp-content/uploads/2026/12/qr-thanh-toan-animelist.jpg" alt="Mã QR thanh toán AnimeList" width="240" loading="eager"><p>Gửi ảnh biên lai qua <strong>Zalo: 0946665705</strong> để shop duyệt đơn nhanh nhất.</p></div>';
}, 5 );

add_filter( 'site_icon_meta_tags', function () {
	return array(
		'<link rel="shortcut icon" href="https://animelist.id.vn/wp-content/uploads/2026/12/animelist-favicon-48.png" type="image/png">',
		'<link rel="icon" href="https://animelist.id.vn/wp-content/uploads/2026/12/animelist-favicon-48.png" sizes="48x48" type="image/png">',
		'<link rel="icon" href="https://animelist.id.vn/wp-content/uploads/2026/12/animelist-favicon-192.png" sizes="192x192" type="image/png">',
		'<link rel="apple-touch-icon" href="https://animelist.id.vn/wp-content/uploads/2026/12/animelist-favicon-192.png">',
		'<meta name="msapplication-TileImage" content="https://animelist.id.vn/wp-content/uploads/2026/12/animelist-favicon-192.png">',
	);
} );

/* ------------------------------------------------------------------
 * Bảo mật: Chặn lộ user qua REST API & Header bảo mật HTTP
 * ---------------------------------------------------------------- */
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! current_user_can( 'list_users' ) ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

add_action( 'template_redirect', function () {
	if ( ! is_admin() && ! is_user_logged_in() && isset( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

add_action( 'send_headers', function () {
	if ( ! headers_sent() ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	}
} );

add_filter( 'gettext', function ( $translated, $text, $domain ) {
	if ( 'woocommerce' === $domain ) {
		$map = array(
			'Your cart is currently empty!' => 'Giỏ hàng của bạn đang trống!',
			'Your cart is empty'            => 'Giỏ hàng của bạn đang trống',
			'New in store'                  => 'Sản phẩm nổi bật',
		);
		if ( isset( $map[ $text ] ) ) {
			return $map[ $text ];
		}
	}
	return $translated;
}, 20, 3 );


/* ==================================================================
 * 1. BỘ LỌC NGÔN TỪ TỤC TĨU ĐA NGÔN NGỮ & BÌNH LUẬN GÓC SƯU TẦM
 * ================================================================ */

function neko_fold_vietnamese_ascii( $text ) {
	$map = array(
		'à'=>'a','á'=>'a','ạ'=>'a','ả'=>'a','ã'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ậ'=>'a','ẩ'=>'a','ẫ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ặ'=>'a','ẳ'=>'a','ẵ'=>'a','ä'=>'a',
		'è'=>'e','é'=>'e','ẹ'=>'e','ẻ'=>'e','ẽ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ệ'=>'e','ể'=>'e','ễ'=>'e','ë'=>'e',
		'ì'=>'i','í'=>'i','ị'=>'i','ỉ'=>'i','ĩ'=>'i','ï'=>'i','î'=>'i',
		'ò'=>'o','ó'=>'o','ọ'=>'o','ỏ'=>'o','õ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ộ'=>'o','ổ'=>'o','ỗ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ợ'=>'o','ở'=>'o','ỡ'=>'o','ö'=>'o',
		'ù'=>'u','ú'=>'u','ụ'=>'u','ủ'=>'u','ũ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ự'=>'u','ử'=>'u','ữ'=>'u','û'=>'u','ü'=>'u',
		'ỳ'=>'y','ý'=>'y','ỵ'=>'y','ỷ'=>'y','ỹ'=>'y','ÿ'=>'y',
		'đ'=>'d','ñ'=>'n','ç'=>'c','ß'=>'ss',
	);
	return strtr( $text, $map );
}

function neko_detect_profanity( $raw ) {
	$text = trim( (string) $raw );
	if ( '' === $text ) {
		return false;
	}
	$text = preg_replace( '/[\x{200B}-\x{200D}\x{FEFF}\x{00AD}]+/u', '', $text );
	$low  = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );

	// 1. Nhật / Trung / Hàn / Nga / Thái / ký tự đặc trưng
	$non_latin = array(
		'くそ','クソ','糞','ばか','バカ','馬鹿','あほ','アホ','阿呆','死ね','しね','シネ','ぶっ殺す','殺す','ちくしょう','畜生','きもい','キモイ','うざい','ウザイ','くたばれ','クズ','ゴミ','まんこ','マンコ','ちんこ','チンコ','ちんぽ','チンポ','ファック','ビッチ','ヤリマン','消えろ',
		'操你妈','草泥马','肏你妈','傻逼','煞笔','沙雕','妈的','他妈的','卧槽','我操','我草','滚蛋','去死','废物','垃圾','杂种','贱人','婊子','荡妇','王八蛋','混蛋','蠢货','白痴','智障','二逼','装逼','狗屎','狗娘养','鸡巴','死妈',
		'씨발','시발','씨빨','시팔','ㅅㅂ','ㅆㅂ','개새끼','개색기','개세끼','병신','ㅂㅅ','지랄','ㅈㄹ','존나','ㅈㄴ','미친놈','미친년','미친새끼','꺼져','닥쳐','염병','엿먹어','보지','자지','창녀','걸레','호로새끼','썅','느금마','니애미',
		'блядь','блять','сука','пиздец','пизда','нахуй','хуй','хуйня','ебать','ебаный','ёбаный','уёбок','мудак','дебил','долбоёб','говно','дерьмо','шлюха','тварь',
		'ควย','เหี้ย','สัส','เย็ด','อีดอก','ชาติหมา',
		'scheiße',
	);
	foreach ( $non_latin as $w ) {
		if ( false !== mb_strpos( $low, $w, 0, 'UTF-8' ) ) {
			return true;
		}
	}

	// 2. Từ tục tiếng Việt có dấu chính xác (không chặn nhầm các/lớn/buổi/đủ/đeo/điểm/ngủ/phố/dài/đi)
	$vi_accented_regex = '/(?<![\p{L}\p{N}])(' . implode( '|', array(
		'đụ','địt','đéo','cặc','cặk','lồn','lồz','lòn','buồi','dái','đĩ','điếm','phò','cứt','cút','nứng','chịch','xoạc','ngu','đm','đmm','đcm','đcmm','đkm','đkmm',
		'chó\s*đẻ','óc\s*chó','mất\s*dạy','khốn\s*nạn','khốn\s*kiếp','súc\s*vật','đồ\s*ngu','ngu\s*học','ngu\s*dốt','ngu\s*ngốc','ngu\s*si','ngu\s*vãi','ngu\s*như\s*chó','ngu\s*như\s*bò',
		'con\s*đĩ','con\s*phò','con\s*điếm','con\s*chó','thằng\s*chó','đồ\s*chó','đồ\s*khốn','thằng\s*khốn','con\s*khốn','thằng\s*ngu','con\s*ngu','thằng\s*điên','con\s*điên','đồ\s*điên',
		'mẹ\s*mày','má\s*mày','cha\s*mày','bố\s*mày','bà\s*mày','cụ\s*mày','mẹ\s*kiếp','tiên\s*sư','tổ\s*sư','chết\s*mẹ','chết\s*cha','chết\s*tiệt','cả\s*nhà\s*mày',
		'hãm\s*lồn','xàm\s*lồn','như\s*lồn','như\s*cặc','như\s*buồi','như\s*cứt','ăn\s*cứt','bốc\s*cứt','cục\s*cứt','vãi\s*lồn','vãi\s*cặc','vãi\s*buồi','vãi\s*dái','vãi\s*cứt','xạo\s*lồn','xạo\s*chó',
		'rác\s*rưởi','biến\s*mẹ','cút\s*đi','cút\s*mẹ','im\s*mồm','câm\s*mồm','ngậm\s*mồm','mất\s*nết','vô\s*học','vô\s*văn\s*hóa','hèn\s*hạ','bỉ\s*ổi','dâm\s*đãng','bú\s*cu','bú\s*cặc','sờ\s*lồn','móc\s*lồn','mặt\s*lồn','mặt\s*cặc','đầu\s*buồi',
	) ) . ')(?![\p{L}\p{N}])/u';
	if ( preg_match( $vi_accented_regex, $low ) ) {
		return true;
	}

	// 3. Chuẩn hóa bỏ dấu + giải mã leetspeak + gộp ký tự lặp
	$ascii        = neko_fold_vietnamese_ascii( $low );
	$leet         = strtr( $ascii, array(
		'0'=>'o','1'=>'i','3'=>'e','4'=>'a','5'=>'s','7'=>'t','@'=>'a','$'=>'s','!'=>'i','|'=>'i',
	) );
	$spaced       = preg_replace( '/[^a-z0-9]+/', ' ', $leet );
	$dedup2       = preg_replace( '/([a-z])\1{2,}/', '$1$1', $spaced );
	$dedup1       = preg_replace( '/([a-z])\1+/', '$1', $spaced );
	$no_sep       = preg_replace( '/[\s._*\/\\-]+/', '', $leet );
	$no_sep_dedup = preg_replace( '/([a-z])\1+/', '$1', $no_sep );

	// 4. Từ tục không dấu, viết tắt, từ đồng nghĩa & tiếng Anh/Nhật/Trung/Hàn/Tây Ban Nha/Pháp/Nga/Đức/Indo
	$latin_words = array(
		'dm','dmm','dcm','dcmm','dkm','dkmm','cdm','cdmm','vcl','vkl','vl','vlz','vlon','cl','clm','clmm','cmm','cmnr','cc','sml','ml',
		'loz','cak','kac','cax','kax','djt','djtme','dit','ditme','duma','dume','dumemay','ditconme','ditcu','ditbo','ditba',
		'du ma','du me','du cha','du bo','du dit','dit me','dit cu','dit bo','dit ba',
		'deo biet','deo them','deo can','deo mua','deo co','deo phai','deo hieu','deo tin','deo care',
		'vai lon','vai cac','vai buoi','vai dai','vai cut','vai l','xam lon','ham lon','xao lon','xao cho','nhu lon','nhu cac','nhu cc','nhu cut','nhu buoi',
		'cai lon','cai cac','cai buoi','con cac','con cu','con di','con pho','con diem','con cho','con loz','thang cho','thang ngu','thang loz','thang dien','thang khon',
		'do cho','do ngu','do dien','do khon','do loz','do rac','do pho','do di','do diem',
		'cho de','oc cho','mat day','khon nan','khon kiep','suc vat','ngu hoc','ngu dot','ngu ngoc','ngu si','ngu vai','ngu nhu cho','ngu nhu bo',
		'me may','ma may','cha may','bo may','ba may','cu may','me kiep','tien su','to su','chet me','chet cha','chet tiet','ca nha may',
		'an cut','boc cut','cuc cut','cut di','cut me','bien me','rac ruoi','im mom','cam mom','ngam mom','mat net','vo hoc','vo van hoa','hen ha','bi oi',
		'bu cu','bucu','bu cac','so lon','moc lon','mat lon','mat cac','dau buoi','dam dang',
		'fuck','fuk','fck','fuc','fuq','fucker','fucking','fucked','motherfucker','motherfucking','mofo','mf','wtf','stfu','lmfao',
		'shit','shitty','shite','bullshit','horseshit','dipshit','apeshit',
		'bitch','bitches','bitching','bitchy','son of a bitch',
		'asshole','arsehole','dumbass','jackass','smartass','fatass','badass',
		'bastard','cunt','dick','dickhead','cock','cocksucker','pussy','whore','slut','slutty','skank','prick','twat','wanker','tosser','bollocks','bugger',
		'douche','douchebag','scumbag','retard','retarded','moron','imbecile','idiot','idiotic','stupid','dumb','jerk','scum',
		'suck my','piss off','pissed off','go to hell','what the hell','kill yourself','kys',
		'faggot','fag','nigger','nigga','chink','spic','kike','tranny','thot','porn','porno','blowjob','handjob','rape','rapist','pedophile','pedo',
		'baka','bakayaro','kuso','kusoyaro','kusottare','aho','kimoi','uzai','chikusho','manko','chinko','chinpo','kutabare','yariman',
		'cnm','nmsl','tmd','nmb','wocao','caonima','shabi','sb','sabi','gundan','qusi','wangbadan','baichi','zhizhang',
		'sibal','ssibal','shibal','gaesaekki','byeongsin','byungsin','jiral','jonna','michinnom','kkeojeo','dakchyeo',
		'puta','puto','pendejo','cabron','joder','gilipollas','maricon','mierda','carajo','hijo de puta','chinga','chingada','verga','culero','boludo','pelotudo','caralho','porra','foda se','filho da puta','merda','babaca',
		'merde','putain','connard','connasse','salope','encule','batard','fdp','ntm','nique ta mere','va te faire','bordel','trouduc',
		'blyat','blyad','suka','cyka','nahui','nakhui','pizdec','pizda','ebat','khui','mudak','debil','govno',
		'scheisse','arschloch','hurensohn','fotze','wichser','schlampe','missgeburt','verpiss dich','fick dich','ficken','vollidiot',
		'anjing','bangsat','kontol','memek','ngentot','bajingan','bego','goblok','tolol','jancok',
	);
	$latin_regex = '/\b(' . implode( '|', array_map( function ( $w ) {
		return str_replace( ' ', '\s+', preg_quote( $w, '/' ) );
	}, $latin_words ) ) . ')\b/i';

	foreach ( array( $spaced, $dedup2, $dedup1 ) as $variant ) {
		if ( preg_match( $latin_regex, $variant ) ) {
			return true;
		}
	}

	// 5. Bắt kiểu lách luật chèn dấu chấm/sao/gạch ngang giữa các chữ cái (vd: f.u.c.k, f*ck, d.m, v.c.l, c.a.c, l.o.n)
	$evasion_exact = array(
		'fuck','fck','fuk','shit','bitch','asshole','cunt','whore','slut','bastard','motherfucker','dickhead','cocksucker',
		'ditme','duma','dume','djtme','vlon','caonima','shabi','sibal','ssibal','gaesaekki','blyat','pizdec','putain','connard','scheisse','hurensohn','arschloch','pendejo','caralho',
	);
	foreach ( $evasion_exact as $ev ) {
		if ( false !== strpos( $no_sep, $ev ) || false !== strpos( $no_sep_dedup, $ev ) ) {
			return true;
		}
	}
	if ( preg_match( '/(?<![a-z0-9])(d[\s._*\/\\-]+m|d[\s._*\/\\-]+c[\s._*\/\\-]+m|d[\s._*\/\\-]+k[\s._*\/\\-]+m|v[\s._*\/\\-]+c[\s._*\/\\-]+l|v[\s._*\/\\-]+k[\s._*\/\\-]+l|c[\s._*\/\\-]+m[\s._*\/\\-]+m|c[\s._*\/\\-]+a[\s._*\/\\-]+c|l[\s._*\/\\-]+o[\s._*\/\\-]+n|d[\s._*\/\\-]+i[\s._*\/\\-]+t|f[\s._*\/\\-]+u[\s._*\/\\-]+c[\s._*\/\\-]+k|f[\s._*\/\\-]+k|s[\s._*\/\\-]+h[\s._*\/\\-]+i[\s._*\/\\-]+t|b[\s._*\/\\-]+i[\s._*\/\\-]+t[\s._*\/\\-]+c[\s._*\/\\-]+h)(?![a-z0-9])/i', $leet ) ) {
		return true;
	}

	return false;
}

function neko_filter_profane_comments( $commentdata ) {
	$content = isset( $commentdata['comment_content'] ) ? (string) $commentdata['comment_content'] : '';
	$author  = isset( $commentdata['comment_author'] ) ? (string) $commentdata['comment_author'] : '';
	if ( neko_detect_profanity( $content ) || neko_detect_profanity( $author ) ) {
		wp_die(
			'<h2>Bình luận không được chấp nhận</h2><p>Nội dung hoặc tên hiển thị của bạn chứa từ ngữ tục tĩu, xúc phạm hoặc biến thể bị cấm. Vui lòng sử dụng ngôn từ văn minh, lịch sự khi bình luận tại AnimeList.</p>',
			'Ngôn từ không phù hợp',
			array(
				'response'  => 400,
				'back_link' => true,
			)
		);
	}
	return $commentdata;
}
add_filter( 'preprocess_comment', 'neko_filter_profane_comments', 1 );

/* Cho phép bình luận trên trang Góc sưu tầm (Shop) và mọi sản phẩm */
function neko_open_shop_comments( $open, $post_id ) {
	if ( function_exists( 'wc_get_page_id' ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		if ( $shop_id > 0 && (int) $post_id === $shop_id ) {
			return true;
		}
	}
	if ( 'product' === get_post_type( $post_id ) ) {
		return true;
	}
	return $open;
}
add_filter( 'comments_open', 'neko_open_shop_comments', 20, 2 );

/* Điều hướng mượt về khu bình luận sau khi gửi bình luận trên Góc sưu tầm */
function neko_shop_comment_redirect( $location, $comment ) {
	if ( function_exists( 'wc_get_page_id' ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		if ( $shop_id > 0 && (int) $comment->comment_post_ID === $shop_id ) {
			$base = get_permalink( $shop_id );
			$q    = wp_parse_url( $location, PHP_URL_QUERY );
			return $base . ( $q ? '?' . $q : '' ) . '#neko-shop-comments';
		}
	}
	return $location;
}
add_filter( 'comment_post_redirect', 'neko_shop_comment_redirect', 10, 2 );

/* Thanh tiện ích đầu trang Góc sưu tầm: nút Tra cứu / Hủy đơn hàng & Bình luận */
function neko_shop_quick_actions() {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return;
	}
	$track_pg  = get_page_by_path( 'tra-cuu-don-hang' );
	$track_url = $track_pg ? get_permalink( $track_pg ) : home_url( '/tra-cuu-don-hang/' );
	echo '<div class="neko-shop-bar">';
	echo '<a class="btn primary sm" href="' . esc_url( $track_url ) . '">Kiểm tra &amp; Hủy đơn hàng</a>';
	echo '<a class="btn sm" href="#neko-shop-comments">Bình luận Góc sưu tầm</a>';
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'neko_shop_quick_actions', 5 );

/* Khung Bình luận & Thảo luận ngay dưới danh sách sản phẩm tại Góc sưu tầm */
function neko_render_shop_comments() {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return;
	}
	$shop_id = (int) wc_get_page_id( 'shop' );
	if ( $shop_id <= 0 ) {
		return;
	}
	$comments = get_comments(
		array(
			'post_id' => $shop_id,
			'status'  => 'approve',
			'orderby' => 'comment_date_gmt',
			'order'   => 'DESC',
		)
	);
	?>
	<section class="neko-shop-comments sec" id="neko-shop-comments" aria-label="Bình luận Góc sưu tầm">
		<div class="sec-h">
			<div>
				<p class="eyebrow">Cộng đồng AnimeList</p>
				<h2>Bình luận &amp; Thảo luận Góc sưu tầm (<?php echo (int) count( $comments ); ?>)</h2>
			</div>
		</div>
		<p class="neko-cmt-rule">Mọi người có thể trao đổi, hỏi đáp hoặc góp ý về manga và phụ kiện tại đây. Hệ thống tự động chặn toàn bộ từ ngữ nói tục, xúc phạm và biến thể ở mọi ngôn ngữ.</p>

		<div class="neko-cmt-box">
			<?php
			comment_form(
				array(
					'title_reply'          => 'Viết bình luận của bạn',
					'title_reply_to'       => 'Trả lời %s',
					'label_submit'         => 'Gửi bình luận',
					'class_submit'         => 'btn primary',
					'comment_notes_before' => '<p class="neko-cmt-note">Vui lòng bình luận văn minh, lịch sự.</p>',
					'comment_field'        => '<p class="comment-form-comment"><label for="comment">Nội dung bình luận *</label><textarea id="comment" name="comment" cols="45" rows="4" maxlength="2000" required placeholder="Nhập câu hỏi hoặc cảm nhận của bạn về Góc sưu tầm..."></textarea></p>',
				),
				$shop_id
			);
			?>
		</div>

		<?php if ( ! empty( $comments ) ) : ?>
			<ol class="neko-cmt-list">
				<?php foreach ( $comments as $c ) : ?>
					<li class="neko-cmt-item" id="comment-<?php echo (int) $c->comment_ID; ?>">
						<div class="neko-cmt-head">
							<strong><?php echo esc_html( $c->comment_author ); ?></strong>
							<time datetime="<?php echo esc_attr( get_comment_date( 'c', $c ) ); ?>"><?php echo esc_html( get_comment_date( 'd/m/Y H:i', $c ) ); ?></time>
						</div>
						<div class="neko-cmt-body"><?php echo wpautop( esc_html( $c->comment_content ) ); ?></div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php else : ?>
			<p class="neko-cmt-empty">Chưa có bình luận nào. Hãy là người đầu tiên chia sẻ cảm nhận tại Góc sưu tầm!</p>
		<?php endif; ?>
	</section>
	<?php
}
add_action( 'woocommerce_after_main_content', 'neko_render_shop_comments', 25 );

/* ==================================================================
 * 2. KIỂM TRA TRẠNG THÁI, XEM CHI TIẾT & HỦY ĐƠN HÀNG (WOOCOMMERCE)
 * ================================================================ */

/* Mở nút Hủy đơn cho cả trạng thái Chờ thanh toán, Tạm giữ (CK/QR) và Đang xử lý (COD) */
function neko_valid_cancel_statuses( $statuses ) {
	return array( 'pending', 'on-hold', 'processing', 'failed' );
}
add_filter( 'woocommerce_valid_order_statuses_for_cancel', 'neko_valid_cancel_statuses', 20 );

function neko_norm_phone_str( $phone ) {
	$d = preg_replace( '/\D+/', '', (string) $phone );
	if ( 0 === strpos( $d, '84' ) && strlen( $d ) >= 10 ) {
		$d = '0' . substr( $d, 2 );
	}
	return $d;
}

function neko_order_status_meta( $status ) {
	$map = array(
		'pending'    => array( 'label' => 'Chờ thanh toán', 'step' => 1, 'tone' => 'warn' ),
		'on-hold'    => array( 'label' => 'Tạm giữ (chờ xác nhận)', 'step' => 1, 'tone' => 'warn' ),
		'processing' => array( 'label' => 'Đang xử lý & chuẩn bị hàng', 'step' => 2, 'tone' => 'info' ),
		'completed'  => array( 'label' => 'Đã hoàn thành', 'step' => 3, 'tone' => 'good' ),
		'cancelled'  => array( 'label' => 'Đã hủy', 'step' => 0, 'tone' => 'bad' ),
		'refunded'   => array( 'label' => 'Đã hoàn tiền', 'step' => 0, 'tone' => 'bad' ),
		'failed'     => array( 'label' => 'Thanh toán thất bại', 'step' => 0, 'tone' => 'bad' ),
	);
	return isset( $map[ $status ] ) ? $map[ $status ] : array( 'label' => ucfirst( $status ), 'step' => 1, 'tone' => 'info' );
}

function neko_user_can_view_order( $order, $contact = '' ) {
	if ( ! $order || ! is_a( $order, 'WC_Order' ) ) {
		return false;
	}
	if ( is_user_logged_in() ) {
		$uid  = get_current_user_id();
		$user = wp_get_current_user();
		if ( current_user_can( 'manage_woocommerce' ) ) {
			return true;
		}
		if ( $uid > 0 && (int) $order->get_user_id() === $uid ) {
			return true;
		}
		if ( $user && ! empty( $user->user_email ) && strtolower( trim( $user->user_email ) ) === strtolower( trim( (string) $order->get_billing_email() ) ) ) {
			return true;
		}
	}
	$contact = trim( (string) $contact );
	if ( '' !== $contact ) {
		if ( false !== strpos( $contact, '@' ) ) {
			if ( strtolower( $contact ) === strtolower( trim( (string) $order->get_billing_email() ) ) ) {
				return true;
			}
		} else {
			$c_phone = neko_norm_phone_str( $contact );
			$b_phone = neko_norm_phone_str( $order->get_billing_phone() );
			$s_phone = method_exists( $order, 'get_shipping_phone' ) ? neko_norm_phone_str( $order->get_shipping_phone() ) : '';
			if ( strlen( $c_phone ) >= 8 && ( $c_phone === $b_phone || ( '' !== $s_phone && $c_phone === $s_phone ) ) ) {
				return true;
			}
		}
	}
	return false;
}

function neko_render_order_card( $order, $contact_for_form = '' ) {
	$oid     = $order->get_id();
	$status  = $order->get_status();
	$meta    = neko_order_status_meta( $status );
	$can_can = $order->has_status( array( 'pending', 'on-hold', 'processing', 'failed' ) );
	$created = $order->get_date_created();
	$date_tx = $created ? $created->date_i18n( 'd/m/Y H:i' ) : '';
	$addr    = trim( implode( ', ', array_filter( array( $order->get_shipping_address_1() ?: $order->get_billing_address_1(), $order->get_shipping_city() ?: $order->get_billing_city() ) ) ) );
	$name    = trim( ( $order->get_shipping_first_name() ?: $order->get_billing_first_name() ) . ' ' . ( $order->get_shipping_last_name() ?: $order->get_billing_last_name() ) );
	$phone   = $order->get_billing_phone() ?: ( method_exists( $order, 'get_shipping_phone' ) ? $order->get_shipping_phone() : '' );
	ob_start();
	?>
	<article class="neko-ord-card" id="order-<?php echo (int) $oid; ?>">
		<div class="neko-ord-head">
			<div>
				<h3>Đơn hàng #<?php echo esc_html( $order->get_order_number() ); ?></h3>
				<p class="neko-ord-sub">Ngày đặt: <?php echo esc_html( $date_tx ); ?> · Thanh toán: <?php echo esc_html( $order->get_payment_method_title() ?: 'Chưa rõ' ); ?></p>
			</div>
			<span class="neko-ord-badge tone-<?php echo esc_attr( $meta['tone'] ); ?>"><?php echo esc_html( $meta['label'] ); ?></span>
		</div>

		<?php if ( $meta['step'] > 0 ) : ?>
			<ol class="neko-ord-steps" aria-label="Tiến độ đơn hàng">
				<li class="<?php echo $meta['step'] >= 1 ? 'done' : ''; ?>"><span>1</span>Đã tiếp nhận</li>
				<li class="<?php echo $meta['step'] >= 2 ? 'done' : ''; ?>"><span>2</span>Đang xử lý</li>
				<li class="<?php echo $meta['step'] >= 3 ? 'done' : ''; ?>"><span>3</span>Hoàn thành</li>
			</ol>
		<?php endif; ?>

		<div class="neko-ord-grid">
			<div>
				<h4>Sản phẩm đã đặt</h4>
				<ul class="neko-ord-items">
					<?php foreach ( $order->get_items() as $item ) : ?>
						<li>
							<span><?php echo esc_html( $item->get_name() ); ?> × <?php echo (int) $item->get_quantity(); ?></span>
							<strong><?php echo wp_kses_post( wc_price( $item->get_total(), array( 'currency' => $order->get_currency() ) ) ); ?></strong>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="neko-ord-totals">
					<?php if ( (float) $order->get_discount_total() > 0 ) : ?>
						<div><span>Giảm giá:</span><strong>−<?php echo wp_kses_post( wc_price( $order->get_discount_total(), array( 'currency' => $order->get_currency() ) ) ); ?></strong></div>
					<?php endif; ?>
					<div><span>Phí giao hàng:</span><strong><?php echo wp_kses_post( wc_price( $order->get_shipping_total(), array( 'currency' => $order->get_currency() ) ) ); ?></strong></div>
					<div class="grand"><span>Tổng thanh toán:</span><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></div>
				</div>
			</div>
			<div>
				<h4>Thông tin nhận hàng</h4>
				<p><strong>Người nhận:</strong> <?php echo esc_html( $name ?: 'Khách hàng' ); ?></p>
				<?php if ( $phone ) : ?><p><strong>Số điện thoại:</strong> <?php echo esc_html( $phone ); ?></p><?php endif; ?>
				<?php if ( $order->get_billing_email() ) : ?><p><strong>Email:</strong> <?php echo esc_html( $order->get_billing_email() ); ?></p><?php endif; ?>
				<?php if ( $addr ) : ?><p><strong>Địa chỉ:</strong> <?php echo esc_html( $addr ); ?></p><?php endif; ?>
			</div>
		</div>

		<?php if ( $can_can ) : ?>
			<div class="neko-ord-acts">
				<form method="post" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng #<?php echo esc_js( $order->get_order_number() ); ?> do đặt nhầm không?');">
					<?php wp_nonce_field( 'neko_cancel_order_' . $oid, 'neko_cancel_nonce' ); ?>
					<input type="hidden" name="neko_cancel_order_id" value="<?php echo (int) $oid; ?>">
					<input type="hidden" name="neko_lookup_order_id" value="<?php echo (int) $oid; ?>">
					<input type="hidden" name="neko_lookup_contact" value="<?php echo esc_attr( $contact_for_form ); ?>">
					<button type="submit" class="btn danger sm">Hủy đơn hàng (đặt nhầm)</button>
				</form>
				<span class="neko-ord-hint">Bạn có thể tự hủy khi đơn chưa hoàn tất giao hàng.</span>
			</div>
		<?php endif; ?>
	</article>
	<?php
	return ob_get_clean();
}

function neko_order_tracker_shortcode() {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	do_action( 'litespeed_control_set_nocache', 'neko order tracker' );
	if ( ! function_exists( 'wc_get_order' ) ) {
		return '<p>Hệ thống đơn hàng chưa sẵn sàng.</p>';
	}

	$notice_html    = '';
	$lookup_id_raw  = isset( $_REQUEST['neko_lookup_order_id'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['neko_lookup_order_id'] ) ) : '';
	$lookup_contact = isset( $_REQUEST['neko_lookup_contact'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['neko_lookup_contact'] ) ) : '';

	if ( isset( $_POST['neko_cancel_order_id'], $_POST['neko_cancel_nonce'] ) ) {
		$cancel_id = absint( $_POST['neko_cancel_order_id'] );
		$nonce     = sanitize_text_field( wp_unslash( $_POST['neko_cancel_nonce'] ) );
		if ( $cancel_id > 0 && wp_verify_nonce( $nonce, 'neko_cancel_order_' . $cancel_id ) ) {
			$ord = wc_get_order( $cancel_id );
			if ( $ord && neko_user_can_view_order( $ord, $lookup_contact ) ) {
				if ( $ord->has_status( array( 'pending', 'on-hold', 'processing', 'failed' ) ) ) {
					$ord->update_status( 'cancelled', 'Khách hàng tự hủy đơn hàng do đặt nhầm.' );
					$notice_html = '<div class="neko-ord-alert ok">Đã hủy thành công đơn hàng #' . esc_html( $ord->get_order_number() ) . '. Nếu bạn cần đặt lại, hãy quay lại Góc sưu tầm nhé!</div>';
				} else {
					$notice_html = '<div class="neko-ord-alert err">Đơn hàng #' . esc_html( $ord->get_order_number() ) . ' hiện ở trạng thái không thể tự hủy.</div>';
				}
			} else {
				$notice_html = '<div class="neko-ord-alert err">Không thể xác minh quyền hủy cho đơn hàng này.</div>';
			}
		} else {
			$notice_html = '<div class="neko-ord-alert err">Phiên xác thực đã hết hạn, vui lòng tải lại trang và thử lại.</div>';
		}
	}

	$lookup_card = '';
	if ( '' !== $lookup_id_raw ) {
		$oid = absint( preg_replace( '/\D+/', '', $lookup_id_raw ) );
		$ord = $oid > 0 ? wc_get_order( $oid ) : false;
		if ( ! $ord ) {
			$notice_html .= '<div class="neko-ord-alert err">Không tìm thấy đơn hàng mã #' . esc_html( $lookup_id_raw ) . '. Vui lòng kiểm tra lại mã đơn.</div>';
		} elseif ( ! neko_user_can_view_order( $ord, $lookup_contact ) ) {
			$notice_html .= '<div class="neko-ord-alert err">Email hoặc số điện thoại không khớp với đơn hàng #' . esc_html( $ord->get_order_number() ) . '.</div>';
		} else {
			$lookup_card = neko_render_order_card( $ord, $lookup_contact );
		}
	}

	ob_start();
	?>
	<div class="neko-tracker">
		<div class="page-h">
			<div>
				<p class="eyebrow">Quản lý mua sắm</p>
				<h1>Kiểm tra &amp; Hủy đơn hàng</h1>
				<p>Tra cứu trạng thái xử lý, xem lại thông tin chi tiết đơn hàng hoặc tự hủy nhanh nếu bạn đặt nhầm.</p>
			</div>
		</div>

		<?php echo $notice_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<form class="neko-track-form" method="post" action="">
			<div class="neko-track-fields">
				<label>
					<span>Mã đơn hàng *</span>
					<input type="text" name="neko_lookup_order_id" required placeholder="VD: 233" value="<?php echo esc_attr( $lookup_id_raw ); ?>">
				</label>
				<label>
					<span>Email hoặc Số điện thoại đặt hàng <?php echo is_user_logged_in() ? '(tuỳ chọn nếu là đơn của bạn)' : '*'; ?></span>
					<input type="text" name="neko_lookup_contact" <?php echo is_user_logged_in() ? '' : 'required'; ?> placeholder="VD: email@gmail.com hoặc 09xxxxxxxx" value="<?php echo esc_attr( $lookup_contact ); ?>">
				</label>
				<button type="submit" class="btn primary">Kiểm tra đơn hàng</button>
			</div>
		</form>

		<?php if ( '' !== $lookup_card ) : ?>
			<div class="neko-ord-section">
				<h2>Kết quả tra cứu</h2>
				<?php echo $lookup_card; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>

		<?php if ( is_user_logged_in() ) :
			$uid   = get_current_user_id();
			$user  = wp_get_current_user();
			$by_id = wc_get_orders( array( 'customer_id' => $uid, 'limit' => 20, 'orderby' => 'date', 'order' => 'DESC' ) );
			$by_em = ( $user && ! empty( $user->user_email ) ) ? wc_get_orders( array( 'billing_email' => $user->user_email, 'limit' => 20, 'orderby' => 'date', 'order' => 'DESC' ) ) : array();
			$seen  = array();
			$mine  = array();
			foreach ( array_merge( $by_id, $by_em ) as $o ) {
				if ( ! isset( $seen[ $o->get_id() ] ) ) {
					$seen[ $o->get_id() ] = true;
					$mine[]               = $o;
				}
			}
			?>
			<div class="neko-ord-section">
				<h2>Đơn hàng của bạn (<?php echo (int) count( $mine ); ?>)</h2>
				<?php if ( ! empty( $mine ) ) : ?>
					<?php foreach ( $mine as $o ) : ?>
						<?php echo neko_render_order_card( $o, '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php endforeach; ?>
				<?php else : ?>
					<p class="neko-cmt-empty">Tài khoản của bạn chưa có đơn hàng nào. Bạn có thể ghé <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" style="color:var(--accent2);text-decoration:underline">Góc sưu tầm</a> để mua sắm.</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'neko_order_tracker', 'neko_order_tracker_shortcode' );
