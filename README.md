# AnimeList — Neko Station WordPress Theme

Repository chia sẻ giao diện **Neko Station** (`neko-station`) và danh sách plugin sử dụng cho website xem anime & bán hàng WordPress.

## Thành phần bao gồm
- `wp-content/themes/neko-station/`: Giao diện WordPress **Neko Station** (đã tùy biến):
  - Kho phim anime (`anime`) kèm trình phát tập tại chỗ (MP4/YouTube/Vimeo/iframe).
  - Nút **Đăng nhập / Đăng ký / Tài khoản** trực tiếp trên thanh menu (AJAX modal).
  - Tích hợp **WooCommerce** cho cửa hàng sản phẩm, giỏ hàng, thanh toán và gửi email đơn hàng.

## Plugins sử dụng
1. **WooCommerce** (`11.3.2`) — Quản lý sản phẩm, giỏ hàng, đặt hàng và email thông báo đơn hàng.
2. **Big File Uploads** (`2.2.3`) — Hỗ trợ tải file video dung lượng lớn vào Thư viện media WordPress.

## Hướng dẫn cài đặt
1. Cài đặt WordPress mới.
2. Copy thư mục `wp-content/themes/neko-station` vào `wp-content/themes/` trên WordPress của bạn và kích hoạt giao diện **Neko Station**.
3. Vào **Plugin → Cài mới**, tìm và kích hoạt:
   - **WooCommerce**
   - **Big File Uploads**
4. Vào **Cài đặt → Tổng quan** bật **Ai cũng có thể đăng ký** (vai trò mặc định: `Thành viên đăng ký`) nếu muốn cho khách tự đăng ký tài khoản.
5. Vào **Cài đặt → Đường dẫn tĩnh** và bấm **Lưu thay đổi** để cập nhật đường dẫn cho `Kho phim` và `WooCommerce`.
