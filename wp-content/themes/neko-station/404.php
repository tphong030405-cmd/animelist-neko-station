<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<div class="empty">
	<h1 style="margin:0 0 8px;color:var(--fg)">Không tìm thấy trang này</h1>
	<p>Trang bạn mở không tồn tại hoặc đã được chuyển đi.</p>
	<p><a href="<?php echo esc_url( get_post_type_archive_link( 'anime' ) ); ?>">Vào kho phim</a> · <a href="<?php echo esc_url( get_post_type_archive_link( 'san_pham' ) ); ?>">Ghé cửa hàng</a></p>
</div>
<?php get_footer(); ?>
