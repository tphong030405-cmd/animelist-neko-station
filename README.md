# AnimeList — Website Xem Anime & Góc Sưu Tầm (Neko Station)

Website kết hợp **xem anime trực tuyến**, **tin tức anime 12 tháng** và **cửa hàng sưu tầm** xây dựng trên nền tảng **WordPress 7.2 + WooCommerce** cùng giao diện tùy biến **`Neko Station`**.

- **Địa chỉ website:** https://animelist.id.vn/
- **Ngôn ngữ & nền tảng:** WordPress 7.2, PHP 8.3, LiteSpeed, Theme `Neko Station` (`v1.2.3`), WooCommerce `11.4.1`.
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
1. **Trang chủ tinh gọn & Thanh điều hướng trên ô tìm kiếm:** Trang chủ chỉ hiển thị mục **Mới cập nhật**; thanh menu phía trên thanh tìm kiếm gồm `Trang chủ`, `Kho phim`, `Góc sưu tầm`, `Đơn hàng`, `Tin tức`, `Liên hệ`, `Zalo: 0946665705`.
2. **Kho phim Anime (`CPT: anime`):** Trình phát tập tại chỗ (hỗ trợ `.mp4`/`.webm`, YouTube, Vimeo, iframe Google Drive `/preview`), lưu tập đang xem (`localStorage`), phím tắt `←` / `→`. Đã cập nhật các bộ *Tanya Chiến Ký (ss1)*, *No Game No Life* (2 tập) và *Houseki no Kuni* (12/12 tập nhúng Google Drive kèm poster IMDb).
3. **Góc sưu tầm, Mã giảm giá & Thanh toán QR:** Tích hợp WooCommerce + trang Đặt hàng tùy chỉnh (`[neko_checkout]`), hỗ trợ mã giảm giá (`anime2026` -10%, `ANIME20K` -20.000₫ đơn từ 100k, `TANYA50K` -50.000₫ đơn từ 300k), ẩn ô nhập lại mã sau khi áp dụng, tích hợp **Thanh toán trực tiếp qua mã QR** (`bacs`) và tối ưu tương phản khung thông báo WooCommerce ở cả chế độ Sáng/Tối.
4. **Tin tức Anime (20 bài viết, Tháng 1–12):** Chuyên mục `Tin tức Anime` đủ 20 bài trải đều 12 tháng kèm đủ **20 ảnh poster anime tương ứng**, có bộ lọc theo tháng (`?thang=1..12`) và tìm kiếm trực tiếp AJAX.
5. **Tài khoản & Bảo mật đăng nhập:** Popup Đăng nhập / Đăng ký AJAX kèm phép tính xác nhận 4 phép toán (`+`, `-`, `×`, `÷`), tối đa 3 lần nhập sai (tạm khóa 5 phút theo IP nếu sai 3 lần).
6. **Liên hệ khách hàng:** Trang `/lien-he/` kết nối Zalo `0946665705` và form gửi tin nhắn (không điền sẵn thông tin cá nhân) lưu vào `Liên hệ KH` (`lien_he_khach`) trong `wp-admin`.
7. **Sao lưu tự động 00:00 lên Google Drive:** Múi giờ `Asia/Ho_Chi_Minh` (UTC+7), `WPvivid Backup` căn lịch chạy đúng `00:00:00` hằng ngày (`17:00 UTC`), gửi trực tiếp lên thư mục `wpvivid_backup` trên Google Drive và tự dọn bản cục bộ trên host.
8. **Bình luận Góc sưu tầm & Bộ lọc cấm nói tục đa ngôn ngữ:** Cho phép khách bình luận trực tiếp tại `/cua-hang/#neko-shop-comments` và trên từng trang sản phẩm; bộ lọc `preprocess_comment` tự động chặn ngôn từ tục tĩu, từ đồng nghĩa và biến thể lách luật (tiếng Việt có/không dấu, Anh, Nhật, Trung, Hàn, Nga, Tây Ban Nha, Pháp, Đức, Thái, Indonesia) mà không chặn nhầm từ thông thường.
9. **Tra cứu trạng thái & Hủy đơn hàng (`/tra-cuu-don-hang/`):** Shortcode `[neko_order_tracker]` hỗ trợ cả khách đã đăng nhập lẫn tra cứu bằng **Mã đơn + Email/SĐT**, hiển thị thanh tiến độ 3 bước, chi tiết sản phẩm/người nhận và nút **Hủy đơn hàng (đặt nhầm)** cho các đơn chưa hoàn tất (`pending`, `on-hold`, `processing`, `failed`).
10. **SEO, Bảo mật & Tối ưu tốc độ:** Xác minh Google Search Console, nộp `wp-sitemap.xml`, biểu tượng chữ `AL` màu tím chuẩn favicon (`48×48` / `192×192`), chặn lộ user qua `/wp-json/wp/v2/users` (`404`) và `/?author=`, chặn `/readme.html` & `/license.txt`, bổ sung HTTP Security Headers (`HSTS`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) và đạt PageSpeed Desktop `100/100/100/100`, Mobile `99/100/100/100`.
11. **Giao diện Responsive tối ưu cho mọi điện thoại (`v1.2.3`):** Tự co khít khung đầu trang, thanh menu, ô tìm kiếm, trang sản phẩm WooCommerce (xếp dọc 1 cột), lưới Góc sưu tầm (`2 cột` trên điện thoại phổ thông `390–768px`, `1 cột` trên màn hình `≤ 360px`), trang xem phim và trang tra cứu đơn hàng — không tràn ngang (`0px` overflow) trên mọi kích thước điện thoại.

## Plugins sử dụng
1. **WooCommerce** (`11.4.1`) — Quản lý sản phẩm, giỏ hàng, thanh toán (COD & QR), mã giảm giá và đơn hàng.
2. **Big File Uploads** (`2.2.3`) — Nâng giới hạn tải video dung lượng lớn lên `500 MB`.
3. **WPvivid Backup** (`0.9.140`) — Sao lưu tự động cơ sở dữ liệu + file WordPress lên Google Drive lúc `00:00` hằng ngày.
4. **LiteSpeed Cache** (`7.9.5`) — Tối ưu bộ nhớ đệm, tốc độ tải trang và điểm PageSpeed Insights.
5. **Yoast SEO** (`29.1`) — Tối ưu thẻ meta, sơ đồ trang `wp-sitemap.xml` và SEO tìm kiếm.
6. **WP 2FA** (`4.4.0`) — Hỗ trợ xác thực hai yếu tố cho tài khoản quản trị.

## Hướng dẫn cài đặt
1. Cài đặt WordPress mới và thiết lập múi giờ **Hồ Chí Minh (`Asia/Ho_Chi_Minh`, UTC+7)**, Đường dẫn tĩnh `/%postname%/`.
2. Copy thư mục `wp-content/themes/neko-station` vào `wp-content/themes/` và kích hoạt **Neko Station**.
3. Cài đặt và kích hoạt các plugin: **WooCommerce**, **Big File Uploads**, **WPvivid Backup**, **LiteSpeed Cache**, **Yoast SEO**, **WP 2FA**.
4. Vào **Cài đặt → Tổng quan** bật **Ai cũng có thể đăng ký** (vai trò mặc định: `subscriber`).
5. Tạo các trang **Tin tức** (`[neko_news]`), **Liên hệ** (`[neko_contact]`), **Đặt hàng** (`[neko_checkout]`), **Tra cứu đơn hàng** (`[neko_order_tracker]`), cùng các trang pháp lý (**Giới thiệu**, **Chính sách bảo mật**, **Chính sách đổi trả hàng**) và lưu lại **Cài đặt → Đường dẫn tĩnh**.
