<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$neko_pid   = get_the_ID();
	$neko_eps   = neko_episodes( $neko_pid );
	$neko_terms = get_the_terms( $neko_pid, 'the_loai' );
	$neko_year  = get_post_meta( $neko_pid, '_neko_year', true );
	?>
	<nav class="crumb" aria-label="Vị trí">
		<a href="<?php echo esc_url( get_post_type_archive_link( 'anime' ) ); ?>">Kho phim</a><span>/</span><span><?php the_title(); ?></span>
	</nav>

	<div class="watch" id="watch" data-pid="<?php echo esc_attr( $neko_pid ); ?>" data-title="<?php echo esc_attr( wp_strip_all_tags( get_the_title() ) ); ?>" data-episodes="<?php echo esc_attr( wp_json_encode( $neko_eps ) ); ?>">
		<div>
			<div class="stage" id="stage">
				<div class="stage-art"><?php echo neko_cover( $neko_pid, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>

			<div class="now">
				<div>
					<h1 id="nowT"><?php the_title(); ?></h1>
					<p id="nowM"><?php echo count( $neko_eps ) ? (int) count( $neko_eps ) . ' tập' : 'Chưa có tập nào'; ?></p>
				</div>
				<div class="pn">
					<button type="button" class="btn" data-act="prev" id="btnPrev">‹ Tập trước</button>
					<button type="button" class="btn primary" data-act="next" id="btnNext">Tập sau ›</button>
				</div>
			</div>

			<div class="info">
				<div class="prose"><?php the_content(); ?></div>
				<div class="row">
					<?php if ( $neko_terms && ! is_wp_error( $neko_terms ) ) : foreach ( $neko_terms as $neko_t ) : ?>
						<a class="tag" href="<?php echo esc_url( get_term_link( $neko_t ) ); ?>"><?php echo esc_html( $neko_t->name ); ?></a>
					<?php endforeach; endif; ?>
					<?php if ( $neko_year ) : ?><span class="tag"><?php echo esc_html( $neko_year ); ?></span><?php endif; ?>
					<?php if ( count( $neko_eps ) ) : ?><span class="tag"><?php echo (int) count( $neko_eps ); ?> tập</span><?php endif; ?>
					<?php if ( current_user_can( 'edit_post', $neko_pid ) ) : ?>
						<span style="flex:1"></span>
						<a class="btn sm" href="<?php echo esc_url( get_edit_post_link( $neko_pid ) ); ?>">Sửa phim và danh sách tập</a>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<aside class="eps">
			<h2>Danh sách tập</h2>
			<div class="eplist" id="eplist">
				<?php if ( $neko_eps ) : foreach ( $neko_eps as $neko_i => $neko_ep ) : $neko_n = $neko_i + 1; ?>
					<button type="button" class="ep" data-act="ep" data-ep="<?php echo (int) $neko_n; ?>">
						<span class="n"><?php echo (int) $neko_n; ?></span>
						<span class="t"><?php echo esc_html( '' !== $neko_ep['title'] ? $neko_ep['title'] : 'Tập ' . $neko_n ); ?></span>
						<span class="seen" aria-label="Đã xem">✓</span>
					</button>
				<?php endforeach; else : ?>
					<p style="margin:6px;color:var(--muted)">Chưa có tập nào. Thêm trong khung "Danh sách tập" khi sửa phim này.</p>
				<?php endif; ?>
			</div>
		</aside>
	</div>
<?php endwhile; ?>
<?php get_footer(); ?>
