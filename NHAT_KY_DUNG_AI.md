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

## Lần 7: Cấu hình SEO, Google Search Console, Favicon chữ AL & Tối ưu PageSpeed
- **Hỏi AI việc gì:** Đưa trang `animelist.id.vn` hiển thị trên Google khi tìm tên miền, đổi biểu tượng trang thành chữ `AL` màu tím và tối ưu điểm PageSpeed Insights / SEO lên mức cao nhất.
- **AI sai hoặc thiếu chỗ nào:** Ban đầu Google Search vẫn hiển thị ảnh mặc định của WordPress vì kích thước favicon chưa có bản bội số `48×48` / `192×192`, và trang chủ tải dư CSS của WooCommerce/Blocks làm giảm điểm hiệu năng.
- **Kiểm tra và sửa thế nào:** Xác minh chủ sở hữu qua thẻ meta Google Search Console, nộp `wp-sitemap.xml`, tạo và gắn bộ favicon `animelist-favicon-48.png` & `animelist-favicon-192.png` qua `site_icon_meta_tags`, cài đặt `Yoast SEO` + `LiteSpeed Cache`, bỏ tải tài nguyên dư trên trang chủ, kiểm tra lại PageSpeed Insights đạt **100/100/100/100** (Desktop) và **99/100/100/100** (Mobile).

## Lần 8: Tích hợp Thanh toán QR, tối ưu mã giảm giá & sửa tương phản Dark Mode
- **Hỏi AI việc gì:** Đổi mã giảm giá thành `anime2026`, ẩn ô nhập lại mã giảm giá sau khi đã áp mã, thêm phương thức **Thanh toán trực tiếp qua QR** và sửa lỗi khung thông báo lỗi WooCommerce bị nền trắng chữ trắng trong Dark Mode.
- **AI sai hoặc thiếu chỗ nào:** Ở chế độ tối (Dark Mode), khung `.wc-block-components-notice-banner.is-error` của WooCommerce Blocks giữ nền hồng nhạt mặc định trong khi chữ kế thừa màu sáng của theme khiến thông báo lỗi bị chìm không đọc được.
- **Kiểm tra và sửa thế nào:** Tải ảnh mã QR lên Thư viện Media gắn vào cổng `bacs` (`woocommerce_thankyou_bacs`), bổ sung CSS tương phản cao cho toàn bộ `.wc-block-components-notice-banner` ở cả Dark Mode và Light Mode trong `style.css` (`NEKO_VER` `1.2.1`), xóa cache LiteSpeed và test trực tiếp trên `/thanh-toan/`.

## Lần 9: Tăng cường bảo mật, hoàn thiện trang pháp lý & đồng nhất giấy phép GPL-2.0
- **Hỏi AI việc gì:** Rà soát và khắc phục các hạng mục bảo mật và hoàn thiện website theo báo cáo kiểm tra.
- **AI sai hoặc thiếu chỗ nào:** Một số thành phần mặc định của WordPress như `/readme.html`, `/wp-json/wp/v2/users`, tên tài khoản `admin`, và form Liên hệ tự điền sẵn tên/email admin có nguy cơ lộ thông tin; đồng thời một vài plugin/theme cũ chưa được dọn sạch.
- **Kiểm tra và sửa thế nào:** Chặn `/wp-json/wp/v2/users` (`404`) và `/?author=` trong `functions.php`, chặn `/readme.html` & `/license.txt` trong `.htaccess`, thêm HTTP Security Headers (`HSTS`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`), đổi tên đăng nhập quản trị khỏi `admin`, gỡ toàn bộ 11 theme thừa và plugin không dùng, cập nhật WooCommerce lên `11.4.1`, xuất bản các trang pháp lý (`Giới thiệu`, `Chính sách bảo mật`, `Chính sách đổi trả hàng`) và cập nhật giấy phép repo sang `GPL-2.0-or-later`.

## Lần 10: Bổ sung phim No Game No Life, Houseki no Kuni & xử lý giới hạn dung lượng host
- **Hỏi AI việc gì:** Thêm 2 bộ anime từ máy tính (**No Game No Life** 2 tập và **Houseki no Kuni** 12 tập ~2,81 GB) cùng ảnh nền poster IMDb cho cả hai bộ.
- **AI sai hoặc thiếu chỗ nào:** Khi tải 12 tập *Houseki no Kuni* trực tiếp lên hosting, máy chủ báo lỗi `"Tập tin được tải không thể chuyển tới wp-content/uploads/2026/12"` do chạm hạn mức ổ đĩa hosting (trong đó có bản sao lưu cục bộ WPvivid cũ chiếm `414,61 MB` và 12 tập 1080p nặng tới `2,81 GB`).
- **Kiểm tra và sửa thế nào:** Xóa bản sao lưu cục bộ cũ trong WPvivid (giữ nguyên toàn bộ bản trên Google Drive, giải phóng `414,61 MB`), chuyển 12 tập *Houseki no Kuni* sang lưu trên Google Drive và nhúng qua link `/preview` (`0 MB` dung lượng host), gắn poster chính thức từ IMDb cho cả 2 bộ phim và kiểm tra phát thử trực tiếp trên trang chủ lẫn từng trang phim.

## Lần 11: Gắn ảnh poster cho đủ 20 bài viết Tin tức Anime
- **Hỏi AI việc gì:** Bổ sung ảnh minh họa cho toàn bộ 20 bài viết ở trang `/tin-tuc/` thay cho khung SVG mặc định.
- **AI sai hoặc thiếu chỗ nào:** Shortcode `[neko_news]` đã hỗ trợ sẵn `neko_cover()`, nhưng 20 bài viết tin tức trước đó chưa có Ảnh đại diện; ngoài ra khi tra cứu tự động 20 mã IMDb ban đầu có 2 mã bị lệch tựa phim (*Tanya* và *Sakamoto Days*).
- **Kiểm tra và sửa thế nào:** Đối chiếu lại đúng 20 tựa phim tương ứng chủ đề từng bài viết, tải 20 ảnh poster chuẩn chiều rộng `600px` (~2 MB tổng cộng), tải lên Media Library, gắn đủ 20/20 bài, xóa cache LiteSpeed và kiểm tra trực tiếp toàn bộ 20 thẻ trên `/tin-tuc/`.

## Lần 12: Bình luận Góc sưu tầm có bộ lọc cấm nói tục đa ngôn ngữ & Tra cứu/Hủy đơn hàng
- **Hỏi AI việc gì:** Cho phép người dùng bình luận tại **Góc sưu tầm** nhưng cấm mọi từ nói tục, từ đồng nghĩa và ngôn ngữ khác; đồng thời thêm tính năng kiểm tra trạng thái, xem lại thông tin và hủy đơn hàng khi đặt nhầm.
- **AI sai hoặc thiếu chỗ nào:** Mặc định WooCommerce chỉ cho khách tự hủy đơn ở trạng thái `pending`/`failed` (ẩn nút Hủy trên các đơn `on-hold` chuyển khoản QR và `processing` COD), và nếu lọc từ tục không dấu thiếu cẩn trọng sẽ dễ chặn nhầm các từ tiếng Việt bình thường như *"các"*, *"lớn"*, *"buổi"*, *"đủ"*, *"ngủ"*.
- **Kiểm tra và sửa thế nào:** Viết bộ lọc hai lớp (khớp có dấu chính xác + chuẩn hóa không dấu/leetspeak/lách luật ký tự + danh sách đa ngôn ngữ Anh/Nhật/Trung/Hàn/Nga/Tây Ban Nha/Pháp/Đức/Thái/Indonesia) gắn vào `preprocess_comment`; mở khu bình luận tại `/cua-hang/#neko-shop-comments`; tạo trang `/tra-cuu-don-hang/` (`[neko_order_tracker]`) gắn nút `Đơn hàng` trên thanh menu và mở quyền tự hủy cho `pending`, `on-hold`, `processing`, `failed`. Kiểm thử thực tế chặn thành công `đ.m shop như c.c` và `f*ck バカ 씨발`, cho phép bình luận lịch sự có từ *"lớn/đủ/các"*, và kiểm tra hiển thị/nút hủy trên đơn `#233` (`Đang xử lý`) so với đơn `#162` (`Đã hoàn thành`).

## Lần 13: Tối ưu giao diện Responsive vừa khít cho mọi điện thoại (`v1.2.3`)
- **Hỏi AI việc gì:** Sửa lỗi thanh đầu trang (`header.top`), nút `Giỏ`, menu và ô tìm kiếm bị tràn sang phải khỏi khung trên màn hình điện thoại, đồng thời căn chỉnh toàn bộ các trang vừa khít mọi dòng máy.
- **AI sai hoặc thiếu chỗ nào:** Lưới 3 cột `.top` (`auto 1fr auto`) cùng kích thước nút công cụ cố định trên màn hình nhỏ (`320–430px`) vượt quá chiều rộng vùng hiển thị, và bố cục WooCommerce mặc định chưa xếp gọn 1 cột/2 cột đều trên mobile.
- **Kiểm tra và sửa thế nào:** Bổ sung cụm CSS responsive (`@media (max-width:768px)` và `@media (max-width:360px)`) trong `style.css`, nâng `NEKO_VER` lên `1.2.3`, xóa cache LiteSpeed và kiểm thử trực tiếp trên các khung điện thoại `390×844`, `360×800` lẫn máy tính `1280×800` trên trang sản phẩm, Góc sưu tầm, Trang chủ và Tra cứu đơn hàng — xác nhận `0px` tràn ngang.
