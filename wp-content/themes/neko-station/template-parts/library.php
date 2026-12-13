<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $wp_query;
$neko_terms  = get_terms( array( 'taxonomy' => 'the_loai', 'hide_empty' => true ) );
$neko_active = is_tax( 'the_loai' ) ? get_queried_object_id() : 0;
?>
<div class="page-h">
	<div>
		<p class="eyebrow">Kho phim</p>
		<h1><?php echo is_tax( 'the_loai' ) ? esc_html( single_term_title( '', false ) ) : 'Tất cả anime'; ?></h1>
		<p><?php echo (int) $wp_query->found_posts; ?> bộ. Chọn một bộ để xem và đổi tập ngay tại trang.</p>
	</div>
	<?php if ( current_user_can( 'publish_posts' ) ) : ?>
		<a class="btn primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=anime' ) ); ?>">+ Thêm anime</a>
	<?php endif; ?>
</div>

<div class="bar">
	<a class="chip<?php echo $neko_active ? '' : ' on'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'anime' ) ); ?>">Tất cả</a>
	<?php if ( $neko_terms && ! is_wp_error( $neko_terms ) ) : foreach ( $neko_terms as $neko_t ) : ?>
		<a class="chip<?php echo ( (int) $neko_t->term_id === (int) $neko_active ) ? ' on' : ''; ?>" href="<?php echo esc_url( get_term_link( $neko_t ) ); ?>"><?php echo esc_html( $neko_t->name ); ?></a>
	<?php endforeach; endif; ?>
</div>

<?php if ( have_posts() ) : ?>
	<div class="grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/card', 'anime' );
		endwhile;
		?>
	</div>
	<?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
<?php else : ?>
	<div class="empty">Chưa có anime nào ở đây.</div>
<?php endif; ?>
