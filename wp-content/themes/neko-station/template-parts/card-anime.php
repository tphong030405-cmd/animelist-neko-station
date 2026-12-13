<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$neko_id    = get_the_ID();
$neko_count = count( neko_episodes( $neko_id ) );
$neko_terms = get_the_terms( $neko_id, 'the_loai' );
$neko_meta  = array();
if ( $neko_terms && ! is_wp_error( $neko_terms ) ) {
	$neko_meta[] = $neko_terms[0]->name;
}
$neko_year = get_post_meta( $neko_id, '_neko_year', true );
if ( $neko_year ) {
	$neko_meta[] = $neko_year;
}
?>
<article class="card">
	<a class="cover tall" href="<?php the_permalink(); ?>" aria-label="Xem <?php echo esc_attr( get_the_title() ); ?>">
		<?php echo neko_cover( $neko_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $neko_count ) : ?><span class="badge"><?php echo (int) $neko_count; ?> tập</span><?php endif; ?>
		<span class="playhint" aria-hidden="true">▶</span>
	</a>
	<div class="cmeta">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( implode( ' · ', $neko_meta ) ); ?></p>
	</div>
	<?php if ( current_user_can( 'edit_post', $neko_id ) ) : ?>
		<div class="acts"><a class="btn sm grow" href="<?php echo esc_url( get_edit_post_link( $neko_id ) ); ?>">Sửa</a></div>
	<?php else : ?>
		<div class="acts" style="padding:0"></div>
	<?php endif; ?>
</article>
