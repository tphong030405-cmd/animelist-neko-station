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
		<p><?php echo (int) $wp_query->found_posts; ?> kết quả trong kho phim, tin tức và cửa hàng.</p>
	</div>
</div>

<?php if ( have_posts() ) : ?>
	<div class="grid">
		<?php
		while ( have_posts() ) :
			the_post();
			$pt = get_post_type();
			if ( 'post' === $pt ) :
				$pid = get_the_ID();
				?>
				<article class="card news-card">
					<a class="cover tall" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
						<?php echo neko_cover( $pid, 'neko-poster' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="badge alt">Tin tức · <?php echo esc_html( get_the_date( 'm/Y' ) ); ?></span>
					</a>
					<div class="cmeta">
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="news-exc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 14, '...' ) ); ?></p>
					</div>
					<div class="acts">
						<a class="btn sm grow" href="<?php the_permalink(); ?>">Đọc bài →</a>
					</div>
				</article>
				<?php
			elseif ( 'product' === $pt && function_exists( 'wc_get_product' ) ) :
				$pid  = get_the_ID();
				$prod = wc_get_product( $pid );
				if ( $prod ) :
					?>
					<article class="card prod">
						<a class="cover sq" href="<?php the_permalink(); ?>"><?php echo neko_cover( $pid, 'neko-square' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<div class="cmeta">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="price"><?php echo esc_html( neko_price( (int) $prod->get_price() ) ); ?></p>
						</div>
						<div class="acts">
							<a class="btn sm grow" href="<?php the_permalink(); ?>">Xem</a>
							<a class="btn sm primary" href="<?php echo esc_url( $prod->add_to_cart_url() ); ?>">Thêm vào giỏ</a>
						</div>
					</article>
					<?php
				endif;
			else :
				get_template_part( 'template-parts/card', 'san_pham' === $pt ? 'product' : 'anime' );
			endif;
		endwhile;
		?>
	</div>
	<?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
<?php else : ?>
	<div class="empty">Không có kết quả phù hợp. Thử từ khóa khác nhé.</div>
<?php endif; ?>
<?php get_footer(); ?>