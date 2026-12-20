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

<?php get_footer(); ?>
