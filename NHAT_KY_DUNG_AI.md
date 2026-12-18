# Nhật Ký Sử Dụng AI Có Trách Nhiệm

- **Dự án:** Website AnimeList — Neko Station (https://animelist.id.vn/)
- **Nguyên tắc:** AI chỉ đóng vai trò hỗ trợ sinh mã nguồn, gợi ý cấu trúc và kiểm tra lỗi. Mọi thay đổi đều được kiểm thử thực tế trên website trước khi chấp nhận; không chia sẻ mật khẩu hay tự động vượt qua xác thực tài khoản (Google OAuth / WordPress Login).

---

## Lần 1: Xây dựng chức năng đăng nhập & xử lý tải video dung lượng lớn
- **Hỏi AI việc gì:** Kiểm tra theme `Neko Station`, nâng giới hạn tải video (2 tập phim ~95–120 MB vượt mức 64 MB mặc định) và tạo popup Đăng nhập / Đăng ký ngay trên thanh menu.
- **AI sai hoặc thiếu chỗ nào:** Công cụ trình duyệt tự động bị giới hạn upload tối đa `50 MiB/file` nên không thể tự tải thẳng 2 file MP4 > 90 MB lên WordPress.
- **Kiểm tra và sửa thế nào:** AI cài đặt plugin `Big File Uploads` nâng giới hạn tải lên của WordPress thành `500 MB`, sau đó người dùng trực tiếp đăng nhập và tải 2 file video tập 1–2 lên Thư viện media. Kiểm tra lại trạng thái `Đã xuất bản` của bộ phim và nút `Đăng nhập` / `admin` trên thanh đầu trang.

## Lần 2: Thêm Liên hệ khách hàng (Zalo), 20 bài tin tức Anime & bố cục thanh menu
- **Hỏi AI việc gì:** Tạo trang Liên hệ khách hàng gắn Zalo `0946665705`, tạo đủ 20 bài viết tin tức anime từ tháng 1 đến tháng 12/2026 và đặt các mục **Góc sưu tầm**, **Tin tức** phía trên thanh tìm kiếm; trang chủ chỉ giữ mục **Mới cập nhật**.
- **AI sai hoặc thiếu chỗ nào:** Ở lần cập nhật đầu tiên, nút **Tin tức** bị đánh dấu sáng (`.on`) cùng lúc với **Trang chủ** trên `/` vì hàm `is_home()` của WordPress trả về `true` khi trang chủ dùng danh sách bài mới nhất. Ngoài ra lúc đầu AI để 2 khối Góc sưu tầm và Tin tức ngay trên trang chủ.
- **Kiểm tra và sửa thế nào:** Sửa điều kiện active thành `( is_home() && ! is_front_page() )` trong `functions.php`, gỡ 2 khối khỏi `front-page.php`, đổi nhãn `Cửa hàng` thành `Góc sưu tầm` trên thanh menu, sau đó kiểm tra lại ở cả màn hình desktop (`1280×800`) và mobile (`780×800`).

## Lần 3: Tích hợp hệ thống mã giảm giá khi mua hàng
- **Hỏi AI việc gì:** Cho phép khách hàng nhập mã giảm giá khi mua hàng trên website.
- **AI sai hoặc thiếu chỗ nào:** Khi kiểm thử thực tế trên `/gio-hang/`, thông báo snackbar của WooCommerce Blocks bị chữ sáng trên nền trắng (khó đọc), và file `style.css` cũ bị cache trình duyệt. Đồng thời hàm `badge()` trong `theme.js` ghi đè số lượng giỏ WooCommerce bằng giỏ `localStorage` cũ.
- **Kiểm tra và sửa thế nào:** Tạo 3 mã mẫu trong WooCommerce (`NEKO10`, `ANIME20K`, `TANYA50K`), bổ sung CSS tương phản cao cho `.wc-block-components-notice-snackbar`, tăng `NEKO_VER` lên `1.0.7` để xóa cache, sửa hàm `badge()`, và kiểm thử áp mã hợp lệ (`250.000 ₫` → `225.000 ₫`), mã sai, đơn tối thiểu và gỡ mã.

## Lần 4: Thêm phép tính xác nhận khi đăng nhập (tối đa 3 lần)
- **Hỏi AI việc gì:** Tạo cơ chế xác nhận phép tính đơn giản (`+`, `-`, `×`, `÷`), tối đa 3 lần nhập sai cho người dùng khi đăng nhập.
- **AI sai hoặc thiếu chỗ nào:** Ban đầu AI đề xuất và cài plugin `Advanced Google reCAPTCHA` — tuy nhiên bản thân công cụ trình duyệt chặn tương tác với các trang có widget CAPTCHA (`BOT_CHECK_DETECTED`), và người dùng muốn phép tính 4 phép toán đơn giản kèm giới hạn 3 lần thay vì plugin bên thứ ba.
- **Kiểm tra và sửa thế nào:** Tự viết module `neko_math_create()` / `neko_math_verify()` bằng PHP + WordPress Transient (khóa tạm 5 phút theo IP sau 3 lần sai) gắn lên popup `#neko-login-form`, `/wp-login.php` và `/tai-khoan/`. Kiểm thử trực tiếp trên `wp-login.php`: sai lần 1 (còn 2/3), sai lần 2 (còn 1/3), đúng lần 3 (vượt qua và reset bộ đếm về `0`).

## Lần 5: Cài đặt tự động sao lưu hằng ngày lúc 00:00 lên Google Drive
- **Hỏi AI việc gì:** Cấu hình tự động sao lưu WordPress lúc `00:00` mỗi ngày và đồng bộ lên Google Drive (thư mục `wordpress`).
- **AI sai hoặc thiếu chỗ nào:** Múi giờ mặc định của WordPress đang là `UTC+0`, và WPvivid bản miễn phí (`v0.9.140`) mặc định hẹn lịch theo `00:00 UTC` (tức `07:00` sáng giờ Việt Nam) kèm random 0–30 phút. Ngoài ra bản miễn phí khóa `readonly` đường dẫn Google Drive ở `root/wpvivid_backup`, không cho đổi tên thành `wordpress`.
- **Kiểm tra và sửa thế nào:** Chuyển múi giờ sang `Asia/Ho_Chi_Minh` (UTC+7), thêm hàm `neko_align_wpvivid_schedule_to_vietnam_midnight()` trong `functions.php` để căn sự kiện `wpvivid_main_schedule_event` về `17:00 UTC` (`00:00` Việt Nam). Người dùng tự thực hiện bước xác thực Google OAuth; AI hoàn tất kết nối, chạy thử sao lưu cơ sở dữ liệu lên Google Drive (`335,28 KB`, `Upload success.`) và ghi rõ giới hạn tên thư mục `wpvivid_backup` để người dùng biết cách tạo lối tắt vào `wordpress`.

## Lần 6: Tạo slide thuyết trình (.pptx) & sửa lỗi mở trên PowerPoint Online
- **Hỏi AI việc gì:** Tạo slide thuyết trình về website có thể xem trước, tải về, chỉnh sửa; sau đó thêm logo Trường Đại học Lạc Hồng và 4 slide trống.
- **AI sai hoặc thiếu chỗ nào:** Phiên bản `.pptx` đầu tiên tạo tối giản bị thiếu các thành phần OpenXML bắt buộc (`docProps/core.xml`, `docProps/app.xml`, `presProps.xml`, `viewProps.xml`, `tableStyles.xml`, `defaultTextStyle`) khiến PowerPoint Online (SharePoint) báo lỗi `Server Error in '/pods' Application`.
- **Kiểm tra và sửa thế nào:** Bổ sung đầy đủ các file OpenXML chuẩn, nhúng logo chính thức của Trường Đại học Lạc Hồng (`494×496` PNG) vào `ppt/media/image1.png`, thêm 4 slide trống (tổng 14 slide) và chạy script kiểm tra hợp lệ toàn bộ 42 file XML/rels bên trong gói `.pptx`.
