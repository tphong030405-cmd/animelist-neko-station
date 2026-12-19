# AnimeList — Website Xem Anime & Góc Sưu Tầm (Neko Station)

Website kết hợp **xem anime trực tuyến**, **tin tức anime 12 tháng** và **cửa hàng sưu tầm** xây dựng trên nền tảng **WordPress 7.2 + WooCommerce** cùng giao diện tùy biến **`Neko Station`**.

- **Địa chỉ website:** https://animelist.id.vn/
- **Ngôn ngữ & nền tảng:** WordPress 7.2, PHP 8.3, LiteSpeed, Theme `Neko Station` (`v1.0.8`), WooCommerce `11.3.2`.
- **Liên hệ hỗ trợ (Zalo):** `0946665705` (https://zalo.me/0946665705)
- **Giấy phép:** GNU General Public License v2.0 or later (`GPL-2.0-or-later`, xem file `LICENSE`)

## Cấu trúc Repository
- `wp-content/themes/neko-station/` — Mã nguồn giao diện WordPress tùy biến **Neko Station**.
- `.gitignore` — Loại trừ file core WordPress, `wp-config.php`, media uploads, cache, log và `.sql`.
- `index.html` — Trang giới thiệu tĩnh (tương thích GitHub Pages).
- `KE_HOACH_DU_AN.md` — Kế hoạch xây dựng và kiểm thử dự án (Markdown).
- `Ke_Hoach_Xay_Dung_Website_AnimeList.docx` — Kế hoạch xây dựng dự án bản Word (`.docx`).
- `NHAT_KY_DUNG_AI.md` — Nhật ký sử dụng AI có trách nhiệm trong quá trình phát triển.
- `LICENSE` — Giấy phép mã nguồn mở GNU GPL v2.0 trở lên (`GPL-2.0-or-later`, đồng nhất với WordPress & theme `Neko Station`).
- `README.md` — Tài liệu tổng quan dự án.

## Tính năng chính
1. **Trang chủ tinh gọn & Thanh điều hướng trên ô tìm kiếm:** Trang chủ chỉ hiển thị mục **Mới cập nhật**; thanh menu phía trên thanh tìm kiếm gồm `Trang chủ`, `Kho phim`, `Góc sưu tầm`, `Tin tức`, `Liên hệ`, `Zalo: 0946665705`.
2. **Kho phim Anime (`CPT: anime`):** Trình phát tập tại chỗ (hỗ trợ `.mp4`/`.webm`, YouTube, Vimeo, iframe), lưu tập đang xem (`localStorage`), phím tắt `←` / `→`.
3. **Góc sưu tầm & Mã giảm giá:** Tích hợp WooCommerce + trang Đặt hàng tùy chỉnh (`[neko_checkout]`), hỗ trợ khung gợi ý mã giảm giá bấm sao chép nhanh (`NEKO10` -10%, `ANIME20K` -20.000₫ đơn từ 100k, `TANYA50K` -50.000₫ đơn từ 300k).
4. **Tin tức Anime (20 bài viết, Tháng 1–12):** Chuyên mục `Tin tức Anime` đủ 20 bài trải đều 12 tháng, có bộ lọc theo tháng (`?thang=1..12`) và tìm kiếm trực tiếp AJAX.
5. **Tài khoản & Bảo mật đăng nhập:** Popup Đăng nhập / Đăng ký AJAX kèm phép tính xác nhận 4 phép toán (`+`, `-`, `×`, `÷`), tối đa 3 lần nhập sai (tạm khóa 5 phút theo IP nếu sai 3 lần).
6. **Liên hệ khách hàng:** Trang `/index.php/lien-he/` kết nối Zalo `0946665705` và form gửi tin nhắn lưu vào `Liên hệ KH` (`lien_he_khach`) trong `wp-admin`.
7. **Sao lưu tự động 00:00 lên Google Drive:** Múi giờ `Asia/Ho_Chi_Minh` (UTC+7), `WPvivid Backup` căn lịch chạy đúng `00:00:00` hằng ngày (`17:00 UTC`), lưu vào thư mục `wpvivid_backup` trên Google Drive.

## Plugins sử dụng
1. **WooCommerce** (`11.3.2`) — Quản lý sản phẩm, giỏ hàng, thanh toán, mã giảm giá và đơn hàng.
2. **Big File Uploads** (`2.2.3`) — Nâng giới hạn tải video dung lượng lớn lên `500 MB`.
3. **WPvivid Backup** (`0.9.140`) — Sao lưu tự động cơ sở dữ liệu + file WordPress lên Google Drive (giữ tối đa 7 bản).

## Hướng dẫn cài đặt
1. Cài đặt WordPress mới và thiết lập múi giờ **Hồ Chí Minh (`Asia/Ho_Chi_Minh`, UTC+7)**.
2. Copy thư mục `wp-content/themes/neko-station` vào `wp-content/themes/` và kích hoạt **Neko Station**.
3. Cài đặt và kích hoạt các plugin: **WooCommerce**, **Big File Uploads**, **WPvivid Backup**.
4. Vào **Cài đặt → Tổng quan** bật **Ai cũng có thể đăng ký** (vai trò mặc định: `subscriber`).
5. Tạo các trang **Tin tức** (`[neko_news]`), **Liên hệ** (`[neko_contact]`), **Đặt hàng** (`[neko_checkout]`) và lưu lại **Cài đặt → Đường dẫn tĩnh**.
