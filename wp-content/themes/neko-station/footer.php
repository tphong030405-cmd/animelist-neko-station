<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$neko_note = get_theme_mod( 'neko_footer_note', 'Trang web này chỉ phục vụ cho học tập.' );
?>
</main>

<footer>
    <span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
    <span><a href="<?php echo esc_url( ( $p_about = get_page_by_path( 'gioi-thieu' ) ) ? get_permalink( $p_about ) : home_url( '/gioi-thieu/' ) ); ?>">Giới thiệu</a> · <a href="<?php echo esc_url( ( $p_priv = get_page_by_path( 'chinh-sach-bao-mat' ) ) ? get_permalink( $p_priv ) : home_url( '/chinh-sach-bao-mat/' ) ); ?>">Chính sách bảo mật</a> · <a href="<?php echo esc_url( ( $p_ret = get_page_by_path( 'chinh-sach-doi-tra' ) ) ? get_permalink( $p_ret ) : home_url( '/chinh-sach-doi-tra/' ) ); ?>">Chính sách đổi trả</a></span>
    <span>Hỗ trợ khách hàng: <a href="https://zalo.me/0946665705" target="_blank" rel="noopener">Zalo 0946665705</a> · <a href="<?php echo esc_url( ( $cp = get_page_by_path( 'lien-he' ) ) ? get_permalink( $cp ) : home_url( '/lien-he/' ) ); ?>">Liên hệ</a></span>
    <?php if ( $neko_note ) : ?>
        <p class="note"><?php echo esc_html( $neko_note ); ?></p>
    <?php endif; ?>
</footer>

<div class="overlay right" id="cart-overlay" data-act="cart-overlay" hidden>
    <div class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="Giỏ hàng">
        <h2>Giỏ hàng</h2>
        <div class="citems" id="cart-items"></div>
        <div class="total"><span>Tổng cộng</span><span id="cart-total">0 ₫</span></div>
        <button type="button" class="btn primary" id="cart-checkout" data-act="checkout" disabled>Mua đồ</button>
        <button type="button" class="btn" style="margin-top:8px" data-act="cart-close">Đóng</button>
    </div>
</div>

<div class="overlay" id="auth-overlay" data-act="auth-overlay" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="<?php echo is_user_logged_in() ? 'Tài khoản' : 'Đăng nhập hoặc đăng ký'; ?>">
        <?php if ( is_user_logged_in() ) : $neko_user = wp_get_current_user(); ?>
            <h2>Tài khoản của bạn</h2>
            <div class="auth-info">
                <p><strong><?php echo esc_html( $neko_user->display_name ? $neko_user->display_name : $neko_user->user_login ); ?></strong></p>
                <p class="auth-sub">@<?php echo esc_html( $neko_user->user_login ); ?> · <?php echo esc_html( $neko_user->user_email ); ?></p>
            </div>
            <div class="mact">
                <?php if ( current_user_can( 'edit_posts' ) ) : ?>
                    <a class="btn primary" href="<?php echo esc_url( admin_url() ); ?>">Trang quản trị</a>
                <?php endif; ?>
                <a class="btn danger" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">Đăng xuất</a>
                <button type="button" class="btn" data-act="auth-close">Đóng</button>
            </div>
        <?php else : ?>
            <div class="auth-tabs" role="tablist">
                <button type="button" class="btn sm primary" data-act="auth-tab" data-tab="login">Đăng nhập</button>
                <?php if ( get_option( 'users_can_register' ) ) : ?>
                    <button type="button" class="btn sm" data-act="auth-tab" data-tab="register">Đăng ký</button>
                <?php endif; ?>
            </div>
            <div class="auth-msg" id="auth-msg" hidden></div>
            <form id="neko-login-form" autocomplete="on">
                <div class="f">
                    <label for="neko-log">Tên đăng nhập hoặc Email</label>
                    <input id="neko-log" name="log" type="text" required autocomplete="username">
                </div>
                <div class="f">
                    <label for="neko-pwd">Mật khẩu</label>
                    <input id="neko-pwd" name="pwd" type="password" required autocomplete="current-password">
                </div>
                <?php echo neko_math_field_html( 'modal' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                <label class="auth-check"><input type="checkbox" name="remember" value="1" checked> Ghi nhớ đăng nhập</label>
                <div class="mact">
                    <a class="auth-link" href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Quên mật khẩu?</a>
                    <span style="flex:1"></span>
                    <button type="button" class="btn" data-act="auth-close">Đóng</button>
                    <button type="submit" class="btn primary">Đăng nhập</button>
                </div>
            </form>
            <?php if ( get_option( 'users_can_register' ) ) : ?>
                <form id="neko-reg-form" hidden autocomplete="on">
                    <div class="f">
                        <label for="neko-ruser">Tên đăng nhập</label>
                        <input id="neko-ruser" name="user_login" type="text" required autocomplete="username">
                    </div>
                    <div class="f">
                        <label for="neko-remail">Email</label>
                        <input id="neko-remail" name="user_email" type="email" required autocomplete="email">
                    </div>
                    <div class="f">
                        <label for="neko-rname">Tên hiển thị (không bắt buộc)</label>
                        <input id="neko-rname" name="display_name" type="text" autocomplete="name">
                    </div>
                    <div class="two">
                        <div class="f">
                            <label for="neko-rpass">Mật khẩu (tối thiểu 6 ký tự)</label>
                            <input id="neko-rpass" name="user_pass" type="password" minlength="6" required autocomplete="new-password">
                        </div>
                        <div class="f">
                            <label for="neko-rpass2">Nhập lại mật khẩu</label>
                            <input id="neko-rpass2" name="user_pass2" type="password" minlength="6" required autocomplete="new-password">
                        </div>
                    </div>
                    <div class="mact">
                        <button type="button" class="btn" data-act="auth-close">Đóng</button>
                        <button type="submit" class="btn primary">Tạo tài khoản</button>
                    </div>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>