<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$neko_id    = get_the_ID();
	$neko_price = (int) get_post_meta( $neko_id, '_neko_price', true );
	$neko_old   = (int) get_post_meta( $neko_id, '_neko_old_price', true );
	$neko_thumb = (string) get_the_post_thumbnail_url( $neko_id, 'thumbnail' );
	$neko_terms = get_the_terms( $neko_id, 'danh_muc' );
	?>
	<nav class="crumb" aria-label="Vị trí">
		<a href="<?php echo esc_url( get_post_type_archive_link( 'san_pham' ) ); ?>">Cửa hàng</a><span>/</span><span><?php the_title(); ?></span>
	</nav>

	<div class="pdetail">
		<div class="cover sq"><?php echo neko_cover( $neko_id, 'neko-square' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<div>
			<?php if ( $neko_terms && ! is_wp_error( $neko_terms ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $neko_terms[0]->name ); ?></p>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<p class="price"><?php echo esc_html( neko_price( $neko_price ) ); ?><?php if ( $neko_old > $neko_price ) : ?><span class="old"><?php echo esc_html( neko_price( $neko_old ) ); ?></span><?php endif; ?></p>
			<div class="prose"><?php the_content(); ?></div>
			<div class="row">
				<button type="button" class="btn primary" data-act="cart-add"
					data-id="<?php echo esc_attr( $neko_id ); ?>"
					data-name="<?php echo esc_attr( wp_strip_all_tags( get_the_title() ) ); ?>"
					data-price="<?php echo esc_attr( $neko_price ); ?>"
					data-img="<?php echo esc_url( $neko_thumb ); ?>">Thêm vào giỏ</button>
				<a class="btn" href="<?php echo esc_url( get_post_type_archive_link( 'san_pham' ) ); ?>">Tiếp tục xem cửa hàng</a>
				<?php if ( current_user_can( 'edit_post', $neko_id ) ) : ?>
					<a class="btn" href="<?php echo esc_url( get_edit_post_link( $neko_id ) ); ?>">Sửa sản phẩm</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php endwhile; ?>
<?php get_footer(); ?>
