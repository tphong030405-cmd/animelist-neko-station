<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
?>
<div class="narrow">
<?php while ( have_posts() ) : the_post(); ?>
    <h1 style="margin:0 0 16px;font-size:30px;font-weight:800"><?php the_title(); ?></h1>
    <div class="prose"><?php the_content(); ?></div>
<?php endwhile; ?>
</div>
<?php get_footer(); ?>