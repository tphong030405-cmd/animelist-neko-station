<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
if ( is_singular( 'post' ) ) :
	$news_pg  = get_page_by_path( 'tin-tuc' );
	$news_cat = get_category_by_slug( 'tin-tuc-anime' );
	$news_url = $news_pg ? get_permalink( $news_pg ) : ( $news_cat ? get_category_link( $news_cat->term_id ) : home_url( '/' ) );
	$ct_pg    = get_page_by_path( 'lien-he' );
	$ct_url   = $ct_pg ? get_permalink( $ct_pg ) : home_url( '/index.php/lien-he/' );
	while ( have_posts() ) :
		the_post();
		$pid = get_the_ID();
		?>
		<nav class="crumb" aria-label="Vị trí">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a><span>/</span>
			<a href="<?php echo esc_url( $news_url ); ?>">Tin tức Anime</a><span>/</span>
			<span><?php the_title(); ?></span>
		</nav>

		<div class="narrow">
			<article class="article-card">
				<header class="article-head">
					<p class="eyebrow">Tháng <?php echo esc_html( get_the_date( 'n/Y' ) ); ?></p>
					<h1><?php the_title(); ?></h1>
					<p class="article-sub">Đăng ngày <?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
				</header>
				<div class="prose"><?php the_content(); ?></div>

				<div class="support-banner">
					<p><strong>Cần tư vấn sản phẩm hoặc yêu cầu thêm anime?</strong> Liên hệ trực tiếp Zalo <strong>0946665705</strong>.</p>
					<div class="zalo-actions">
						<a class="btn sm primary" href="https://zalo.me/0946665705" target="_blank" rel="noopener">Nhắn Zalo 0946665705</a>
						<a class="btn sm" href="<?php echo esc_url( $ct_url ); ?>">Trang liên hệ</a>
					</div>
				</div>

				<div class="article-nav">
					<div><?php previous_post_link( '%link', '‹ %title', true ); ?></div>
					<div><?php next_post_link( '%link', '%title ›', true ); ?></div>
				</div>
			</article>
		</div>

		<?php
		$rel = new WP_Query(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 4,
				'post__not_in'   => array( $pid ),
				'no_found_rows'  => true,
			)
		);
		if ( $rel->have_posts() ) :
			?>
			<section class="sec">
				<div class="sec-h">
					<h2>Tin tức khác</h2>
					<a href="<?php echo esc_url( $news_url ); ?>">Xem đủ 20 tin →</a>
				</div>
				<div class="grid news-grid">
					<?php
					while ( $rel->have_posts() ) :
						$rel->the_post();
						$rpid = get_the_ID();
						?>
						<article class="card news-card">
							<a class="cover tall" href="<?php the_permalink(); ?>"><?php echo neko_cover( $rpid, 'neko-poster' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="badge alt">Tháng <?php echo esc_html( get_the_date( 'n/Y' ) ); ?></span></a>
							<div class="cmeta">
								<p class="news-meta"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							</div>
							<div class="acts"><a class="btn sm grow" href="<?php the_permalink(); ?>">Đọc bài →</a></div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</section>
		<?php endif; ?>
		<?php
	endwhile;
elseif ( is_category( 'tin-tuc-anime' ) || is_home() ) :
	echo neko_render_news_section( is_category() ? get_category_link( get_queried_object_id() ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput
else :
	?>
	<div class="page-h">
		<div>
			<p class="eyebrow">Lưu trữ</p>
			<h1><?php single_cat_title(); ?></h1>
		</div>
	</div>
	<?php if ( have_posts() ) : ?>
		<div class="grid news-grid">
			<?php while ( have_posts() ) : the_post(); $pid = get_the_ID(); ?>
				<article class="card news-card">
					<a class="cover tall" href="<?php the_permalink(); ?>"><?php echo neko_cover( $pid, 'neko-poster' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="badge alt">Tháng <?php echo esc_html( get_the_date( 'n/Y' ) ); ?></span></a>
					<div class="cmeta">
						<p class="news-meta"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="news-exc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
					</div>
					<div class="acts"><a class="btn sm grow" href="<?php the_permalink(); ?>">Đọc bài →</a></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
	<?php else : ?>
		<div class="empty">Chưa có nội dung nào.</div>
	<?php endif; ?>
<?php
endif;
get_footer();