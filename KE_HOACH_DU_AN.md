# KẾ HOẠCH XÂY DỰNG WEBSITE "ANIMELIST — NEKO STATION"

- **Địa chỉ website:** https://animelist.id.vn/
- **Đơn vị thực hiện:** Sinh viên Trường Đại học Lạc Hồng (LHU)
- **Nền tảng:** WordPress 7.2, PHP 8.3, Theme tùy biến `Neko Station` (`v1.0.8`), WooCommerce `11.3.2`
- **Kênh hỗ trợ / Liên hệ:** Zalo `0946665705` (https://zalo.me/0946665705)

---

## 1. Các bước thực hiện kế hoạch xây dựng dự án

1. **Nhờ AI gợi ý themes:** Lúc đầu em có nhờ các công cụ AI gợi ý về themes theo chủ đề anime, đồng thời kết hợp cả chức năng buôn bán và chuyên mục tin tức, thông báo của các bộ anime.
2. **Xem AI tạo themes và lựa chọn theme hợp ý:** Xem các mẫu themes do AI tạo ra và đề xuất, so sánh bố cục rồi lựa chọn theme hợp ý nhất là **Neko Station**.
3. **Thêm nút chức năng và các mục chính:** Thêm những nút như **Đăng nhập** và **thanh tìm kiếm**, cùng các mục chính như **Tin tức**, **Mua sắm (Góc sưu tầm)** và **Kho phim** *(sau đó tiếp tục bổ sung thêm Liên hệ khách hàng qua Zalo, mã giảm giá, phép tính xác nhận đăng nhập và tự động sao lưu lên Google Drive)*.

---

## 2. Mục tiêu & Phạm vi dự án

### Mục tiêu
Xây dựng một website hoàn chỉnh kết hợp **3 chức năng chính** trong cùng một giao diện thống nhất:
1. **Xem anime trực tuyến:** Quản lý danh sách phim, tập phim, trình phát mượt mà hỗ trợ chuyển tập tại chỗ và lưu tiến độ xem.
2. **Góc sưu tầm (Cửa hàng):** Trưng bày và bán các sản phẩm manga/phụ kiện anime, hỗ trợ giỏ hàng, thanh toán và áp dụng mã giảm giá.
3. **Tin tức & Hỗ trợ khách hàng:** Cập nhật chuyên mục tin tức anime xuyên suốt 12 tháng trong năm (đủ 20 bài viết), kèm form liên hệ khách hàng và kết nối trực tiếp qua Zalo.

### Phạm vi triển khai
- Tùy biến giao diện classic PHP theme `Neko Station` hỗ trợ chế độ Sáng/Tối (Light/Dark Mode) và responsive trên máy tính, điện thoại.
- Tích hợp hệ thống tài khoản người dùng (Đăng nhập / Đăng ký AJAX) có phép tính xác nhận 4 phép toán (`+`, `-`, `×`, `÷`, tối đa 3 lần nhập sai).
- Cấu hình sao lưu dữ liệu tự động hằng ngày lúc `00:00` (giờ Việt Nam UTC+7) đồng bộ lên Google Drive.
- Không lưu trữ file media/video dung lượng lớn hay thông tin nhạy cảm (`wp-config.php`, `.sql`, `.log`) lên GitHub.

---

## 3. Phân công nhiệm vụ

*(Ghi chú: Bạn có thể bổ sung/chỉnh sửa họ tên và MSSV các thành viên khác nếu thực hiện theo nhóm.)*

| STT | Thành viên | Vai trò chính | Nhiệm vụ cụ thể |
|---|---|---|---|
| 1 | tphong030405 *(Chủ dự án)* | Quản lý dự án & Full-stack WordPress | Cài đặt hosting/domain, thiết kế và tùy biến theme `Neko Station`, tích hợp WooCommerce, cấu hình mã giảm giá, bảo mật đăng nhập, sao lưu tự động Google Drive, quản lý GitHub |
| 2 | *(Điền tên nếu làm nhóm)* | Nội dung & Media | Biên soạn 20 bài viết tin tức anime (tháng 1–12), cập nhật thông tin phim/tập phim, hình ảnh sản phẩm |
| 3 | *(Điền tên nếu làm nhóm)* | Kiểm thử & Tài liệu | Kiểm thử luồng mua hàng, áp mã giảm giá, liên hệ Zalo, hoàn thiện báo cáo & slide thuyết trình |

---

## 4. Kiến trúc trang & Chức năng chính

### Cấu trúc điều hướng (nằm phía trên thanh tìm kiếm)
- **Trang chủ (`/`):** Tinh gọn, chỉ hiển thị mục **Mới cập nhật** (các bộ anime mới nhất).
- **Kho phim (`/index.php/kho-phim/`):** Danh sách toàn bộ anime (`CPT: anime`, taxonomy `the_loai`).
- **Góc sưu tầm (`/index.php/cua-hang/`):** Cửa hàng WooCommerce (`product`) với các bộ manga (Spy x Family, Chú Thuật Hồi Chiến, Dandadan, Dragon Ball).
- **Tin tức (`/index.php/tin-tuc/`):** Chuyên mục `Tin tức Anime` (20 bài viết từ tháng 1 đến tháng 12/2026) kèm thanh lọc theo từng tháng (`?thang=1..12`).
- **Liên hệ (`/index.php/lien-he/`):** Form gửi tin nhắn lưu vào `lien_he_khach` (`wp-admin`) + nút kết nối nhanh Zalo `0946665705`.
- **Zalo: 0946665705:** Link mở trực tiếp `https://zalo.me/0946665705`.

### Chức năng nổi bật
- **Tìm kiếm trực tiếp (AJAX):** Gợi ý đồng thời Anime, Tin tức và Sản phẩm ngay khi gõ.
- **Trình phát phim (`single-anime.php`):** Hỗ trợ `.mp4`/`.webm` và nhúng YouTube/Vimeo/iframe; tự lưu tập đang xem (`localStorage`), phím tắt `←` / `→`, tự chuyển tập kế tiếp.
- **Giỏ hàng & Mã giảm giá:** Hỗ trợ WooCommerce Blocks (`/gio-hang/`, `/thanh-toan/`) và trang Đặt hàng tùy chỉnh (`/dat-hang/`). Hiển thị sẵn khung gợi ý mã giảm giá bấm sao chép nhanh (`NEKO10`, `ANIME20K`, `TANYA50K`) và kiểm tra điều kiện đơn tối thiểu phía máy chủ.
- **Tài khoản & Bảo mật:** Popup Đăng nhập/Đăng ký AJAX + phép tính xác nhận (`+`, `-`, `×`, `÷`), tối đa 3 lần nhập sai (sai 3 lần tạm khóa 5 phút theo IP bằng WordPress Transient).
- **Sao lưu tự động:** Plugin `WPvivid Backup` (`0.9.140`) kết hợp múi giờ `Asia/Ho_Chi_Minh` và hook căn lịch `00:00:00` giờ Việt Nam (`17:00 UTC`), tự động đẩy bản sao lưu lên Google Drive (`wpvivid_backup`), giữ tối đa 7 bản gần nhất.

---

## 5. Lộ trình triển khai theo từng giai đoạn

| Giai đoạn | Nội dung thực hiện | Sản phẩm đầu ra |
|---|---|---|
| Giai đoạn 1 | Khởi tạo WordPress 7.2, cài đặt & tùy biến theme `Neko Station`, tạo CPT `anime`, `san_pham` | Giao diện khung + kho phim mẫu |
| Giai đoạn 2 | Cài `Big File Uploads` (nâng giới hạn lên 500 MB), đăng tải tập phim, xây dựng chức năng Đăng nhập/Đăng ký AJAX | Trang xem phim & popup tài khoản |
| Giai đoạn 3 | Tích hợp WooCommerce, nhập sản phẩm manga, thiết lập Giỏ hàng / Thanh toán / Đặt hàng | Cửa hàng hoạt động hoàn chỉnh |
| Giai đoạn 4 | Tạo 20 bài viết Tin tức Anime (tháng 1–12), bộ lọc tháng, trang Liên hệ khách hàng & Zalo `0946665705`, đưa Góc sưu tầm & Tin tức lên thanh trên ô tìm kiếm | Chuyên mục tin tức & CSKH |
| Giai đoạn 5 | Thêm hệ thống mã giảm giá (`NEKO10`, `ANIME20K`, `TANYA50K`) và phép tính xác nhận đăng nhập (tối đa 3 lần) | Khuyến mãi & bảo mật đăng nhập |
| Giai đoạn 6 | Cấu hình múi giờ UTC+7, cài đặt WPvivid Backup tự động 00:00 hằng ngày đồng bộ Google Drive; viết tài liệu & slide thuyết trình; đưa lên GitHub | Hệ thống hoàn chỉnh & repo nộp bài |

---

## 6. Kế hoạch kiểm thử & Bàn giao trước khi nộp

- [x] Kiểm tra hiển thị responsive (desktop `1280×800` và mobile `780×800`), không lỗi thanh cuộn thừa ở menu.
- [x] Kiểm tra trang chủ chỉ hiển thị mục **Mới cập nhật**; **Góc sưu tầm** và **Tin tức** mở đúng trang từ thanh menu.
- [x] Kiểm tra đủ 20 bài viết Tin tức Anime và lọc chính xác theo từng tháng (`?thang=1..12`).
- [x] Kiểm tra gửi form **Liên hệ khách hàng** và xác nhận lưu vào `wp-admin` → **Liên hệ KH**.
- [x] Kiểm tra áp dụng mã giảm giá hợp lệ, mã sai, điều kiện đơn tối thiểu và gỡ mã trên cả WooCommerce lẫn `[neko_checkout]`.
- [x] Kiểm tra phép tính xác nhận đăng nhập sinh đủ 4 phép toán (`+`, `-`, `×`, `÷`), đếm ngược 3 lần thử và reset khi nhập đúng.
- [x] Kiểm tra chạy thử sao lưu cơ sở dữ liệu lên Google Drive thành công (`wpvivid_backup`) và lịch kế tiếp khớp `00:00` giờ Việt Nam (`17:00 UTC`).
- [x] Đưa đầy đủ mã nguồn, `README.md`, `KE_HOACH_DU_AN.md`, `Ke_Hoach_Xay_Dung_Website_AnimeList.docx`, `NHAT_KY_DUNG_AI.md`, `LICENSE` và `index.html` lên GitHub.
