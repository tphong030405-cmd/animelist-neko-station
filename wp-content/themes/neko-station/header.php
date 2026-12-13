<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$neko_name  = get_bloginfo( 'name' );
$neko_parts = explode( ' ', $neko_name, 2 );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="top" id="top">
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $neko_name ); ?>, trang chủ"><?php echo esc_html( $neko_parts[0] ); ?><?php if ( ! empty( $neko_parts[1] ) ) : ?><span><?php echo esc_html( $neko_parts[1] ); ?></span><?php endif; ?></a>

	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => 'nav',
			'container_class' => 'nav',
			'menu_class'     => 'nav-list',
			'fallback_cb'    => 'neko_menu_fallback',
			'depth'          => 1,
		)
	);
	?>

	<?php get_search_form(); ?>

	<div class="tools">
		<button type="button" class="icon" data-act="theme" aria-label="Đổi giao diện sáng hoặc tối">◐</button>
		<?php if ( is_user_logged_in() ) : $neko_user = wp_get_current_user(); ?>
			<button type="button" class="btn authbtn" data-act="auth-open" aria-label="Tài khoản"><?php echo esc_html( $neko_user->display_name ? $neko_user->display_name : $neko_user->user_login ); ?></button>
		<?php else : ?>
			<button type="button" class="btn authbtn" data-act="auth-open" aria-label="Đăng nhập">Đăng nhập</button>
		<?php endif; ?>
		<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
			<a class="btn cartbtn" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Mở giỏ hàng">Giỏ <b id="cartN"><?php echo ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0; ?></b></a>
		<?php else : ?>
			<button type="button" class="btn cartbtn" data-act="cart-open" aria-label="Mở giỏ hàng">Giỏ <b id="cartN">0</b></button>
		<?php endif; ?>
	</div>
</header>

<main id="main">
