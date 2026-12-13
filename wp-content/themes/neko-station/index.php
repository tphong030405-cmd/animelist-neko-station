<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
?>
<div class="narrow">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article class="info" style="margin-bottom:18px">
        <h2 style="margin:0 0 6px"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="prose"><?php the_excerpt(); ?></div>
    </article>
<?php endwhile; the_posts_pagination( array( 'prev_text' => '‹', 'next_text' => '›' ) ); else : ?>
    <div class="empty">Chưa có nội dung nào.</div>
<?php endif; ?>
</div>
<?php get_footer(); ?>