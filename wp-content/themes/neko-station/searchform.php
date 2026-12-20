<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr" for="neko-q">Tìm kiếm</label>
	<input id="neko-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Tìm anime, tin tức hoặc sản phẩm..." autocomplete="off">
	<div class="results" id="results" hidden></div>
</form>
