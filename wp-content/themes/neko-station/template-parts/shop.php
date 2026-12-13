<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $wp_query;
$neko_terms  = get_terms( array( 'taxonomy' => 'danh_muc', 'hide_empty' => true ) );
$neko_active = is_tax( 'danh_muc' ) ? get_queried_object_id() : 0;
?>
<div class="page-h">
	<div>
		<p class="eyebrow">Cửa hàng</p>
		<h1><?php echo is_tax( 'danh_muc' ) ? esc_html( single_term_title( '', false ) ) : 'Đồ sưu tầm'; ?></h1>
		<p><?php echo (int) $wp_query->found_posts; ?> sản phẩm. Bạn thêm, sửa ảnh và đổi giá trong trang quản trị.</p>
	</div>
	<?php if ( current_user_can( 'publish_posts' ) ) : ?>
		<a class="btn primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=san_pham' ) ); ?>">+ Thêm sản phẩm</a>
	<?php endif; ?>
</div>

<div class="bar">
	<a class="chip<?php echo $neko_active ? '' : ' on'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'san_pham' ) ); ?>">Tất cả</a>
	<?php if ( $neko_terms && ! is_wp_error( $neko_terms ) ) : foreach ( $neko_terms as $neko_t ) : ?>
		<a class="chip<?php echo ( (int) $neko_t->term_id === (int) $neko_active ) ? ' on' : ''; ?>" href="<?php echo esc_url( get_term_link( $neko_t ) ); ?>"><?php echo esc_html( $neko_t->name ); ?></a>
	<?php endforeach; endif; ?>
</div>

<?php if ( have_posts() ) : ?>
	<div class="grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/card', 'product' );
		endwhile;
		?>
	</div>
	<?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
<?php else : ?>
	<div class="empty">Chưa có sản phẩm nào. Bấm “Thêm sản phẩm” để tạo mới.</div>
<?php endif; ?>
