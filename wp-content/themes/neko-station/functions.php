<?php
/**
 * Neko Station - chức năng của giao diện.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEKO_VER', '1.0.4' );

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
	wp_enqueue_style( 'neko-style', get_stylesheet_uri(), array( 'neko-fonts' ), NEKO_VER );
	wp_enqueue_script( 'neko-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), NEKO_VER, true );
	wp_localize_script(
		'neko-theme',
		'NEKO',
		array(
			'ajax'      => admin_url( 'admin-ajax.php' ),
			'orderLink' => esc_url_raw( get_theme_mod( 'neko_order_link', '' ) ),
			'authNonce' => wp_create_nonce( 'neko_auth' ),
			'checkoutUrl' => esc_url_raw( ( $cp = get_page_by_path( 'dat-hang' ) ) ? get_permalink( $cp ) : home_url( '/index.php/dat-hang/' ) ),
			'orderNonce'  => wp_create_nonce( 'neko_order' ),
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

/* Tìm kiếm chỉ trong anime và sản phẩm; mỗi trang lưới hiện 24 mục */
function neko_pre_get_posts( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_search() ) {
		$q->set( 'post_type', array( 'anime', 'san_pham' ) );
	}
	if ( $q->is_post_type_archive( array( 'anime', 'san_pham' ) ) || $q->is_tax( array( 'the_loai', 'danh_muc' ) ) ) {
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
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy', 'alt' => get_the_title( $post_id ) ) );
	}
	return neko_art( $post_id . get_the_title( $post_id ), get_the_title( $post_id ) );
}

/* Menu dự phòng khi chưa tạo menu trong Giao diện > Menu */
function neko_menu_fallback() {
	$links = array(
		'Trang chủ' => home_url( '/' ),
		'Kho phim'  => get_post_type_archive_link( 'anime' ),
		'Cửa hàng'  => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : get_post_type_archive_link( 'san_pham' ),
	);
	echo '<nav class="nav" aria-label="Điều hướng chính"><ul>';
	foreach ( $links as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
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
			'post_type'      => array( 'anime', 'product', 'san_pham' ),
			'post_status'    => 'publish',
			'posts_per_page' => 8,
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $p ) {
		$is_anime = ( 'anime' === $p->post_type );
		$wc_p     = ( 'product' === $p->post_type && function_exists( 'wc_get_product' ) ) ? wc_get_product( $p->ID ) : null;
		$meta     = $is_anime ? count( neko_episodes( $p->ID ) ) . ' tập' : ( $wc_p ? neko_price( (int) $wc_p->get_price() ) : neko_price( get_post_meta( $p->ID, '_neko_price', true ) ) );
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

function neko_ajax_login() {
    check_ajax_referer( 'neko_auth', 'nonce' );

    $log      = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
    $pwd      = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
    $remember = ! empty( $_POST['remember'] );

    if ( '' === $log || '' === $pwd ) {
        wp_send_json_error( array( 'message' => 'Vui lòng nhập tên đăng nhập/email và mật khẩu.' ) );
    }

    $user = wp_signon(
        array(
            'user_login'    => $log,
            'user_password' => $pwd,
            'remember'      => $remember,
        ),
        is_ssl()
    );

    if ( is_wp_error( $user ) ) {
        wp_send_json_error( array( 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng.' ) );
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

function neko_checkout_shortcode() {
    $u = is_user_logged_in() ? wp_get_current_user() : null;
    $default_name  = $u ? ( $u->display_name ? $u->display_name : $u->user_login ) : '';
    $default_email = $u ? $u->user_email : '';
    $shop_url      = get_post_type_archive_link( 'san_pham' );
    ob_start();
    ?>
    <div id="neko-checkout-page">
        <div class="co-card" id="neko-checkout-empty" hidden>
            <p style="margin:0 0 14px;color:var(--muted)">Giỏ hàng của bạn đang trống.</p>
            <a class="btn primary" href="<?php echo esc_url( $shop_url ); ?>">Quay lại Cửa hàng</a>
        </div>

        <div id="neko-checkout-wrap" hidden>
            <div class="co-card">
                <h2>Sản phẩm đã chọn</h2>
                <div id="neko-checkout-items"></div>
                <div class="co-total"><span>Tổng cộng</span><strong id="neko-checkout-total">0 ₫</strong></div>
            </div>

            <div class="co-card">
                <h2>Thông tin nhận hàng</h2>
                <div class="auth-msg" id="neko-checkout-msg" hidden></div>
                <form id="neko-checkout-form">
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

    $name    = isset( $_POST['recipient_name'] ) ? sanitize_text_field( wp_unslash( $_POST['recipient_name'] ) ) : '';
    $address = isset( $_POST['shipping_address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['shipping_address'] ) ) : '';
    $email   = isset( $_POST['buyer_email'] ) ? sanitize_email( wp_unslash( $_POST['buyer_email'] ) ) : '';
    $note    = isset( $_POST['order_note'] ) ? sanitize_text_field( wp_unslash( $_POST['order_note'] ) ) : '';
    $raw_it  = isset( $_POST['items'] ) ? json_decode( wp_unslash( $_POST['items'] ), true ) : array();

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

    $body = "Thông tin đơn hàng mới:\n"
        . "Tên người nhận: $name\n"
        . "Địa chỉ nhà: $address\n"
        . "Gmail người mua: $email\n"
        . ( $note ? "Ghi chú: $note\n" : '' )
        . "\nSản phẩm:\n" . implode( "\n", $lines ) . "\n\n"
        . "Tổng cộng: " . neko_price( $total );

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
        update_post_meta( $order_id, '_neko_total', $total );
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
