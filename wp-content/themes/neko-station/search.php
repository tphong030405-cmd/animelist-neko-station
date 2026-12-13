<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
global $wp_query;
?>
<div class="page-h">
	<div>
		<p class="eyebrow">Tìm kiếm</p>
		<h1>Kết quả cho “<?php echo esc_html( get_search_query() ); ?>”</h1>
		<p><?php echo (int) $wp_query->found_posts; ?> kết quả trong kho phim và cửa hàng.</p>
	</div>
</div>

<?php if ( have_posts() ) : ?>
	<div class="grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/card', 'san_pham' === get_post_type() ? 'product' : 'anime' );
		endwhile;
		?>
	</div>
	<?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
<?php else : ?>
	<div class="empty">Không có kết quả phù hợp. Thử từ khóa khác nhé.</div>
<?php endif; ?>
<?php get_footer(); ?>
