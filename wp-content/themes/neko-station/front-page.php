<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

?>

<section class="sec">
	<div class="sec-h">
		<h2>Mới cập nhật</h2>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'anime' ) ); ?>">Xem cả kho phim →</a>
	</div>
	<?php
	$neko_recent = new WP_Query(
		array(
			'post_type'      => 'anime',
			'posts_per_page' => 6,
			'no_found_rows'  => true,
		)
	);
	?>
	<?php if ( $neko_recent->have_posts() ) : ?>
		<div class="grid">
			<?php
			while ( $neko_recent->have_posts() ) :
				$neko_recent->the_post();
				get_template_part( 'template-parts/card', 'anime' );
			endwhile;
			?>
		</div>
	<?php else : ?>
		<div class="empty">Chưa có anime nào.</div>
	<?php endif; wp_reset_postdata(); ?>
</section>

<?php
$neko_has_wc  = function_exists( 'wc_get_product' ) && function_exists( 'wc_get_page_permalink' );
$neko_shop_url = $neko_has_wc ? wc_get_page_permalink( 'shop' ) : get_post_type_archive_link( 'san_pham' );
?>
<section class="sec">
	<div class="sec-h">
		<h2>Góc sưu tầm</h2>
		<a href="<?php echo esc_url( $neko_shop_url ); ?>">Vào cửa hàng →</a>
	</div>
	<?php
	$neko_shop = new WP_Query(
		array(
			'post_type'      => $neko_has_wc ? 'product' : 'san_pham',
			'posts_per_page' => 4,
			'no_found_rows'  => true,
		)
	);
	?>
	<?php if ( $neko_shop->have_posts() ) : ?>
		<div class="grid">
			<?php
			while ( $neko_shop->have_posts() ) :
				$neko_shop->the_post();
				if ( $neko_has_wc ) :
					$pid   = get_the_ID();
					$prod  = wc_get_product( $pid );
					if ( ! $prod ) {
						continue;
					}
					$purl  = get_permalink( $pid );
					$ptitle = get_the_title( $pid );
					?>
					<article class="card prod">
						<a class="cover sq" href="<?php echo esc_url( $purl ); ?>" aria-label="<?php echo esc_attr( $ptitle ); ?>">
							<?php echo neko_cover( $pid, 'neko-square' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</a>
						<div class="cmeta">
							<h3><a href="<?php echo esc_url( $purl ); ?>"><?php echo esc_html( $ptitle ); ?></a></h3>
							<p class="price"><?php echo esc_html( neko_price( (int) $prod->get_price() ) ); ?></p>
						</div>
						<div class="acts">
							<a class="btn sm grow" href="<?php echo esc_url( $purl ); ?>">Xem</a>
							<a class="btn sm primary" href="<?php echo esc_url( $prod->add_to_cart_url() ); ?>">Thêm vào giỏ</a>
						</div>
					</article>
					<?php
				else :
					get_template_part( 'template-parts/card', 'product' );
				endif;
			endwhile;
			?>
		</div>
	<?php else : ?>
		<div class="empty">Chưa có sản phẩm nào.</div>
	<?php endif; wp_reset_postdata(); ?>
</section>

<?php get_footer(); ?>
