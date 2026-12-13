<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$neko_id    = get_the_ID();
$neko_price = (int) get_post_meta( $neko_id, '_neko_price', true );
$neko_old   = (int) get_post_meta( $neko_id, '_neko_old_price', true );
$neko_terms = get_the_terms( $neko_id, 'danh_muc' );
$neko_cat   = ( $neko_terms && ! is_wp_error( $neko_terms ) ) ? $neko_terms[0]->name : '';
$neko_thumb = (string) get_the_post_thumbnail_url( $neko_id, 'thumbnail' );
?>
<article class="card prod">
	<a class="cover sq" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php echo neko_cover( $neko_id, 'neko-square' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $neko_cat ) : ?><span class="badge alt"><?php echo esc_html( $neko_cat ); ?></span><?php endif; ?>
	</a>
	<div class="cmeta">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="price"><?php echo esc_html( neko_price( $neko_price ) ); ?><?php if ( $neko_old > $neko_price ) : ?><span class="old"><?php echo esc_html( neko_price( $neko_old ) ); ?></span><?php endif; ?></p>
	</div>
	<div class="acts">
		<button type="button" class="btn primary sm grow" data-act="cart-add"
			data-id="<?php echo esc_attr( $neko_id ); ?>"
			data-name="<?php echo esc_attr( wp_strip_all_tags( get_the_title() ) ); ?>"
			data-price="<?php echo esc_attr( $neko_price ); ?>"
			data-img="<?php echo esc_url( $neko_thumb ); ?>">Thêm vào giỏ</button>
		<?php if ( current_user_can( 'edit_post', $neko_id ) ) : ?>
			<a class="btn sm" href="<?php echo esc_url( get_edit_post_link( $neko_id ) ); ?>">Sửa</a>
		<?php endif; ?>
	</div>
</article>
