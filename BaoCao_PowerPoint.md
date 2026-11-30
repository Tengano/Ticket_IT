# NỘI DUNG BÁO CÁO POWERPOINT – TICKETIT

> **Quy cách gợi ý:** 24 slide, khổ 16:9, font chữ không chân (Calibri/Arial), màu chủ đạo xanh indigo – xanh dương đồng bộ giao diện hệ thống. Mỗi slide chỉ nên có 4–6 ý chính; các bảng/biểu đồ nên chuyển thành hình ảnh hoặc SmartArt khi dựng PowerPoint.
>
> **Cấu trúc:** 24 slide gồm: mở đầu – bài toán – phân tích thiết kế – xây dựng – kiểm thử – kết quả và hướng phát triển.

---

## Slide 1 – Trang bìa

**Tiêu đề:** HỆ THỐNG HỖ TRỢ IT NỘI BỘ – TICKETIT

**Nội dung:**
- Báo cáo đồ án tốt nghiệp / đồ án môn học
- Sinh viên thực hiện: [Họ và tên] – [MSSV] – [Lớp]
- Giảng viên hướng dẫn: TS. [Họ và tên giảng viên]
- Trường Đại học Vinh – Viện Kỹ thuật và Công nghệ
- Năm 2026

**Hình ảnh gợi ý:** Logo trường + ảnh chụp màn hình tổng quan hệ thống.

**Lời dẫn:** “Kính thưa quý thầy cô, em xin trình bày đồ án xây dựng hệ thống hỗ trợ IT nội bộ TicketIT – giải pháp tập trung hóa việc tiếp nhận và xử lý yêu cầu hỗ trợ kỹ thuật.”

---

## Slide 2 – Nội dung báo cáo

**Nội dung:**
1. Bài toán và mục tiêu hệ thống
2. Phân tích, thiết kế hệ thống
3. Xây dựng và kiểm thử hệ thống
4. Kết quả đạt được, hạn chế và hướng phát triển

**Hình ảnh gợi ý:** 4 khối màu tương ứng 4 phần, kèm số thứ tự.

**Lời dẫn:** “Báo cáo gồm bốn phần chính, đi từ lý do chọn đề tài đến sản phẩm hoàn thiện và định hướng mở rộng.”

---

## Slide 3 – Bài toán và thực trạng

**Tiêu đề:** Tiếp nhận yêu cầu hỗ trợ IT còn phân tán

**Nội dung:**
- Yêu cầu IT đa dạng: máy tính, mạng, máy in, email, phần mềm, tài khoản, bảo mật…
- Người dùng gửi qua nhiều kênh: chat, điện thoại, email, trao đổi trực tiếp
- Không có mã phiếu, không có nguồn dữ liệu duy nhất
- Khó theo dõi trạng thái, người chịu trách nhiệm và tiến độ xử lý
- Phân công cảm tính, thiếu ưu tiên khoa học
- Thiếu lịch sử, khó đo thời gian phản hồi/SLA và khó cải tiến chất lượng
- Rủi ro bảo mật khi trao đổi sự cố qua kênh không kiểm soát

**Hình ảnh gợi ý:** Sơ đồ quy trình thủ công: Người dùng → Chat/Điện thoại/Email/Trực tiếp → Kỹ thuật viên → Ghi chú cá nhân → Không có dữ liệu tổng hợp.

**Lời dẫn:** “Thực trạng cho thấy thông tin bị phân tán, thiếu mã định danh và thiếu dữ liệu để đo lường chất lượng dịch vụ.”

---

## Slide 4 – Mục tiêu và phạm vi hệ thống

**Mục tiêu:**
- Tập trung hóa mọi yêu cầu vào một hệ thống web duy nhất
- Chuẩn hóa vòng đời phiếu với 8 trạng thái và quy tắc chuyển trạng thái
- Tự động sinh mã phiếu, tính ưu tiên, gán nhóm, ghi lịch sử, gửi thông báo
- Tăng minh bạch giữa người yêu cầu và bộ phận IT
- Hỗ trợ ra quyết định bằng dashboard theo vai trò
- Bảo đảm an toàn thông tin và dễ mở rộng

**Phạm vi:**
- Xác thực, phân quyền 4 vai trò – 12 quyền
- Quản lý phiếu, bình luận, ghi chú nội bộ, tệp đính kèm, thông báo
- Quản trị người dùng, phòng ban, vị trí, nhóm xử lý
- Dữ liệu mẫu phục vụ demo và bảo vệ đồ án

**Giới hạn:** Chưa có mobile native, API/SSO, báo cáo nâng cao, tự động phân công, SLA theo giờ hành chính, quét virus tệp.

**Lời dẫn:** “Hệ thống tập trung vào nghiệp vụ cốt lõi của bộ phận IT nội bộ, vừa đủ dùng nhưng có nền tảng để mở rộng.”

---

## Slide 5 – Hệ thống tham khảo và lý do chọn đề tài

**Nội dung:**
| Hệ thống | Điểm tham khảo | Hạn chế với đồ án |
|---|---|---|
| Jira Service Management | Quy trình ITSM, SLA, báo cáo mạnh | Chi phí cao, cấu hình phức tạp |
| Freshservice | Giao diện hiện đại, tự động hóa | Dịch vụ trả phí, phụ thuộc cloud |
| Zendesk Support | Đa kênh, quản lý ticket | Chi phí theo người dùng |
| osTicket | Mã nguồn mở, PHP/MySQL | Giao diện cũ, ít hỗ trợ tiếng Việt |
| GLPI | Mã nguồn mở, quản lý tài sản CNTT | Nặng, nhiều cấu hình |
| **TicketIT** | Tiếng Việt, gọn, dễ đọc, miễn phí, dễ mở rộng | Quy mô nhỏ, chưa có báo cáo nâng cao |

**Kết luận:** Không sao chép toàn bộ tính năng ITSM (quản lý dịch vụ CNTT) lớn; tập trung vào quy trình: tiếp nhận → phân loại → phân công → xử lý → phản hồi → đóng phiếu → thông báo.

**Lời dẫn:** “Các hệ thống lớn có nhiều tính năng nhưng không phù hợp với phạm vi đồ án; TicketIT chọn hướng tinh gọn, Việt hóa và dễ bảo vệ.”

---

## Slide 6 – Tổng quan hệ thống và tác nhân

**Nội dung:**
- **Khách:** đăng nhập, đăng ký, quên/đặt lại mật khẩu
- **Người yêu cầu (Requester):** tạo phiếu; xem phiếu của mình; bình luận; đóng/mở lại; cập nhật hồ sơ
- **Kỹ thuật viên (Agent):** xem tất cả phiếu; cập nhật, phân công, đóng/mở lại; ghi chú nội bộ; đính kèm tệp
- **Trưởng nhóm IT (Lead):** quyền của Agent + `report.view`; điều phối nhóm và hàng đợi
- **Quản trị viên (Admin):** toàn quyền quản lý người dùng, dữ liệu nền, nhóm, cấu hình và mọi phiếu
- **Hệ thống:** sinh mã, tính ưu tiên, ghi lịch sử, gửi thông báo, xử lý email/queue

**Phạm vi dữ liệu:** Requester chỉ thấy phiếu của mình/được giao/theo dõi; Agent/Lead/Admin thấy toàn bộ phiếu theo quyền.

**Hình ảnh gợi ý:** Sơ đồ tác nhân – hệ thống, 4 nhóm người dùng xung quanh khối “TicketIT”.

**Lời dẫn:** “Hệ thống có bốn vai trò chính; mỗi vai trò có phạm vi dữ liệu và quyền thao tác khác nhau.”

---

## Slide 7 – Yêu cầu chức năng

**Nội dung:** 20 yêu cầu chức năng, chia 5 nhóm:

| Nhóm | Mã | Chức năng chính |
|---|---|---|
| Tài khoản & hồ sơ | F01–F04, F19 | Đăng nhập/đăng xuất, đăng ký, quên/đặt lại mật khẩu, xác thực email, đổi mật khẩu, hồ sơ cá nhân |
| Phiếu & tra cứu | F05–F09 | Dashboard theo vai trò, tạo phiếu, danh sách/tìm kiếm/lọc, xem chi tiết, bình luận công khai |
| Cộng tác | F10–F11 | Ghi chú nội bộ, tệp đính kèm |
| Xử lý & thông báo | F12–F14 | Phân công, đổi trạng thái/đóng/mở lại, thông báo trong ứng dụng và email |
| Quản trị & phân quyền | F15–F20 | Người dùng, phòng ban/vị trí, nhóm xử lý, danh mục 2 cấp (dữ liệu nền), phân quyền |

**Điểm nhấn:** mọi thao tác quan trọng đều có kiểm tra quyền, ghi lịch sử và thông báo.

**Hình ảnh gợi ý:** Sơ đồ 5 nhóm chức năng dạng bảng màu.

**Lời dẫn:** “Các yêu cầu chức năng được mã hóa từ F01 đến F20 để thuận tiện cho phân tích, thiết kế và kiểm thử.”

---

## Slide 8 – Yêu cầu phi chức năng và dữ liệu

**Phi chức năng (N01–N12):**
- **Hiệu năng:** phân trang, eager loading, index cơ sở dữ liệu
- **Bảo mật:** bcrypt, CSRF, XSS, SQL injection, RBAC/policy, giới hạn đăng nhập sai
- **Độ tin cậy:** transaction cho tạo phiếu/phân công/đổi trạng thái; lỗi mail không làm hỏng giao dịch
- **Khả dụng:** giao diện tiếng Việt, thông báo lỗi rõ ràng, trạng thái rỗng, hướng dẫn nhập liệu
- **Tương thích:** Chrome, Edge, Firefox, Safari; responsive mobile → desktop
- **Bảo trì – mở rộng:** MVC, Service Layer, Form Request, Policy, Enum; có thể bổ sung báo cáo/API/SSO
- **Vận hành:** backup MySQL/storage, ghi log, truy vết, hỗ trợ truy cập, chất lượng mã nguồn

**Dữ liệu:** người dùng, tổ chức, danh mục, phiếu, trao đổi, lịch sử, thông báo.
**Chất lượng dữ liệu:** email/mã phiếu duy nhất; khóa ngoại; trạng thái/ưu tiên theo enum; múi giờ `Asia/Ho_Chi_Minh`; dữ liệu nhạy cảm không hiển thị sai quyền.

**Lời dẫn:** “Bên cạnh chức năng, hệ thống đặt yêu cầu cao về hiệu năng, bảo mật, độ tin cậy và khả năng bảo trì.”

---

## Slide 9 – Kế hoạch phát triển theo Sprint

**Nội dung:**
| Sprint | Thời lượng | Mục tiêu chính | Sản phẩm đầu ra |
|---|---|---|---|
| **Sprint 1** | 2 tuần | Nền tảng xác thực, phân quyền, dữ liệu tổ chức | Đăng nhập/đăng ký/quên mật khẩu; 4 vai trò; 12 quyền; CRUD người dùng, phòng ban, vị trí, nhóm xử lý; dữ liệu danh mục 2 cấp |
| **Sprint 2** | 2 tuần | Lõi nghiệp vụ quản lý phiếu | Tạo phiếu; sinh mã; tính ưu tiên; danh sách/lọc; chi tiết; phân công; vòng đời trạng thái; bình luận; ghi chú; tệp đính kèm |
| **Sprint 3** | 1,5 tuần | Hoàn thiện trải nghiệm, thông báo, kiểm thử | Dashboard; thông báo database/email; hồ sơ cá nhân; rà soát giao diện; kiểm thử chức năng và bảo mật |

**Cách làm:** Scrum rút gọn, demo sớm sau mỗi Sprint, tích hợp dần và kiểm thử hồi quy.

**Hình ảnh gợi ý:** Timeline 3 Sprint với các mốc bàn giao.

**Lời dẫn:** “Ba Sprint giúp nhóm kiểm soát khối lượng và phát hiện lỗi sớm trước khi bước vào phần nghiệp vụ phức tạp nhất.”

---

## Slide 10 – Ca sử dụng tổng quát

**Nội dung:** 16 ca sử dụng chính:
- **Xác thực:** UC-01 đăng nhập, UC-02 đăng ký, UC-03 quên/đặt lại mật khẩu
- **Tổng quan & phiếu:** UC-04 xem tổng quan, UC-05 tạo phiếu, UC-06 danh sách/lọc, UC-07 chi tiết, UC-08 bình luận/ghi chú, UC-09 đính kèm/tải tệp
- **Xử lý:** UC-10 phân công, UC-11 đổi trạng thái/đóng/mở lại
- **Thông báo & hồ sơ:** UC-12 nhận thông báo, UC-16 cập nhật hồ sơ
- **Quản trị:** UC-13 quản lý người dùng, UC-14 quản lý phòng ban/vị trí, UC-15 quản lý nhóm xử lý

**Đặc tả chi tiết:** UC-05 (tạo phiếu) và UC-10/UC-11 (phân công – cập nhật trạng thái).

**Hình ảnh gợi ý:** Biểu đồ ca sử dụng UML với 4 tác nhân và 16 use case.

**Lời dẫn:** “Biểu đồ ca sử dụng thể hiện rõ tác nhân nào được thực hiện chức năng nào; hai ca sử dụng quan trọng nhất được đặc tả chi tiết.”

---

## Slide 11 – Quy trình tạo phiếu yêu cầu

**Luồng chính:**
1. Người dùng mở form tạo phiếu
2. Hệ thống gợi ý phòng ban/vị trí theo hồ sơ; hiển thị danh mục 2 cấp
3. Nhập tiêu đề, mô tả, chọn mức ảnh hưởng (1–3) và độ khẩn cấp (1–3)
4. Giao diện hiển thị **mức ưu tiên dự kiến** theo thời gian thực
5. Đính kèm tối đa 5 tệp, mỗi tệp ≤ 5 MB
6. Validate bằng `LuuPhieuYeuCauRequest`
7. Transaction: sinh mã `TK-YYYY-NNNNNN`, tính ưu tiên, gán nhóm mặc định, thêm người theo dõi, ghi sự kiện + lịch sử trạng thái
8. Gửi thông báo cho nhóm xử lý; nếu chưa có nhóm thì gửi Lead/Admin
9. Chuyển đến trang chi tiết phiếu

**Ngoại lệ:** thiếu trường bắt buộc → báo lỗi từng trường; tệp sai định dạng/quá dung lượng → từ chối; lỗi DB → rollback; lỗi gửi mail → ghi log, không hỏng giao dịch.

**Hình ảnh gợi ý:** Biểu đồ hoạt động/sequence rút gọn: Người dùng → Form → Validate → Service → DB → Thông báo.

**Lời dẫn:** “Điểm cốt lõi là toàn bộ thao tác tạo phiếu nằm trong một transaction, bảo đảm không tạo phiếu dở dang.”

---

## Slide 12 – Phân công và vòng đời phiếu

**Phân công:**
- Kiểm tra quyền `ticket.assign` và policy trên phiếu
- Chọn nhóm xử lý và/hoặc kỹ thuật viên
- Lần phân công đầu tiên: ghi `phan_cong_luc`, chuyển trạng thái `da_phan_cong`
- Cập nhật `phan_cong_gan_nhat_luc`, ghi sự kiện và gửi thông báo

**Vòng đời 8 trạng thái:**
`moi → da_phan_cong → dang_xu_ly → cho_nguoi_dung / cho_nha_cung_cap → da_giai_quyet → da_dong → mo_lai`

**Quy tắc:**
- Chỉ chuyển trạng thái theo máy trạng thái (`canTransitionTo`)
- Các trạng thái `da_phan_cong`, `dang_xu_ly`, `cho_nguoi_dung`, `cho_nha_cung_cap`, `da_giai_quyet` yêu cầu có người xử lý
- Giải quyết ghi `giai_quyet_luc`; đóng ghi `dong_luc`; mở lại xóa mốc giải quyết/đóng
- Mỗi thay đổi đóng bản ghi lịch sử cũ, tạo bản ghi mới và ghi sự kiện

**Hình ảnh gợi ý:** Biểu đồ trạng thái UML 8 trạng thái; mũi tên thể hiện chuyển đổi hợp lệ.

**Lời dẫn:** “Máy trạng thái là ‘xương sống’ của nghiệp vụ: mọi chuyển đổi sai đều bị chặn ở tầng service.”

---

## Slide 13 – Ma trận ưu tiên và mục tiêu SLA

**Ma trận Ảnh hưởng × Khẩn cấp:**

| Ảnh hưởng / Khẩn cấp | Thấp (1) | Trung bình (2) | Cao (3) |
|---|---|---|---|
| **Thấp (1)** – 1 người | P4 | P4 | P3 |
| **Trung bình (2)** – 1 phòng ban | P4 | P3 | P2 |
| **Cao (3)** – hệ thống dùng chung | P3 | P2 | **P1** |

**Mục tiêu SLA (Service Level Agreement – cam kết mức độ dịch vụ):**

| Mức | Ý nghĩa | Phản hồi đầu | Giải quyết |
|---|---|---|---|
| P1 | Nghiêm trọng | 15 phút | 120 phút |
| P2 | Cao | 30 phút | 240 phút |
| P3 | Trung bình | 120 phút | 480 phút |
| P4 | Thấp | 480 phút | 1.440 phút |

**Hiện trạng:** hệ thống lưu các mốc `phan_hoi_dau_luc`, `giai_quyet_luc`, `dong_luc`; tính vi phạm SLA theo giờ hành chính là hướng phát triển.

**Hình ảnh gợi ý:** Heatmap 3×3 với màu đỏ/cam/vàng/xám tương ứng P1–P4.

**Lời dẫn:** “Ưu tiên được tính tự động, tránh cảm tính và bảo đảm sự cố ảnh hưởng hệ thống dùng chung được xử lý trước.”

---

## Slide 14 – Thiết kế cơ sở dữ liệu

**Nội dung:** 12 bảng nghiệp vụ chính:

| Nhóm | Bảng |
|---|---|
| Tổ chức & người dùng | `nguoi_dung`, `phong_ban`, `vi_tri`, `nhom_xu_ly`, `nhom_xu_ly_nguoi_dung` |
| Danh mục | `danh_muc` (2 cấp, gán nhóm mặc định) |
| Phiếu & cộng tác | `phieu_yeu_cau`, `binh_luan_phieu`, `tep_dinh_kem` |
| Lịch sử & theo dõi | `su_kien_phieu`, `lich_su_trang_thai`, `nguoi_theo_doi` |

**Cột nghiệp vụ chính của `phieu_yeu_cau`:** mã, tiêu đề, mô tả, người yêu cầu, phòng ban, vị trí, danh mục, nhóm, người xử lý, trạng thái, ưu tiên, ảnh hưởng, khẩn cấp, các mốc thời gian.

**Ràng buộc chính:**
- Email, mã phiếu, mã phòng ban/nhóm/danh mục là duy nhất
- Khóa ngoại bảo đảm liên kết; `nguoi_yeu_cau_id` dùng CASCADE, các tham chiếu danh mục/phòng ban/vị trí dùng SET NULL; ứng dụng kiểm tra ràng buộc trước khi xóa
- Trạng thái, ưu tiên, ảnh hưởng, khẩn cấp kiểm soát bằng Enum
- Index trên `(nguoi_yeu_cau_id, trang_thai)`, `(nguoi_xu_ly_id, trang_thai)`, `(nhom_xu_ly_id, trang_thai)`, `created_at`
- Transaction cho tạo phiếu, phân công, đổi trạng thái

**Hình ảnh gợi ý:** ERD các bảng cốt lõi; làm nổi bật `phieu_yeu_cau` ở trung tâm.

**Lời dẫn:** “Thiết kế chuẩn hóa 3NF, ưu tiên toàn vẹn tham chiếu và khả năng truy vấn theo người yêu cầu, người xử lý, nhóm và trạng thái.”

---

## Slide 15 – Kiến trúc hệ thống

**Nội dung:**
- **Kiến trúc phân lớp:** Trình duyệt → Blade/Tailwind/Alpine → Routes/Middleware → Form Request → Controller → Policy → Service → Eloquent → MySQL/Storage/Mail/Queue
- **Service Layer:** `DichVuPhieuYeuCau`, `DichVuTepDinhKem`, `DichVuThongBaoPhieu`
- **Enum nghiệp vụ:** `TrangThaiPhieu`, `UuTienPhieu`, `MucAnhHuong`, `MucKhanCap`, `LoaiBinhLuan`, `LoaiSuKienPhieu`
- **Policy:** `PhieuYeuCauPolicy`, `TepDinhKemPolicy`
- **Middleware:** `auth`, `verified`, `permission:...`, `EnsureUserIsActive`
- **Cấu trúc mã nguồn:** `app/Enums`, `Http/Controllers`, `Http/Requests`, `Models`, `Notifications`, `Policies`, `Services/Phieu`; `resources/views`; `database/migrations` + `seeders`
- **Công nghệ:** PHP 8.3, Laravel 13.36, MySQL 8.4, Blade, Tailwind CSS 4.3, Alpine.js 3.17, Vite 8, Breeze 2.4, Spatie Permission 8.3
- **Môi trường phát triển:** Windows 11 + Laragon/Apache, PHP 8.3.30, MySQL 8.4, VS Code, Git, Laravel Pint, Mailpit

**Lợi ích:** tách biệt trách nhiệm, dễ kiểm thử, dễ bảo trì, kiểm soát transaction và mở rộng module mới.

**Hình ảnh gợi ý:** Sơ đồ kiến trúc phân lớp + sơ đồ triển khai Laragon/Apache/PHP/MySQL/Mailpit.

**Lời dẫn:** “Kiến trúc MVC kết hợp Service Layer giúp controller mỏng, nghiệp vụ tập trung và dễ kiểm thử.”

---

## Slide 16 – Thiết kế bảo mật

**Nội dung:**
- **Xác thực:** email/mật khẩu; mật khẩu hash bằng bcrypt; ghi nhớ đăng nhập; đăng xuất hủy phiên + tái tạo CSRF token
- **Xác thực email:** middleware `verified`; gửi lại email có giới hạn tần suất
- **Xác nhận mật khẩu:** bắt buộc khi đổi mật khẩu/xóa tài khoản
- **Chống brute-force:** tối đa 5 lần sai theo email + IP; khóa tạm thời
- **Chặn tài khoản bị vô hiệu hóa:** kiểm tra khi đăng nhập và mọi request qua `EnsureUserIsActive`
- **Phân quyền:** RBAC (Role-Based Access Control) 4 vai trò – 12 quyền; middleware cho route quản trị; policy cho từng phiếu/tệp
- **Chống CSRF/XSS/SQL injection:** `@csrf`, Blade escaping, Eloquent binding, `#[Fillable]`
- **Tệp đính kèm:** giới hạn 5 MB, whitelist định dạng, lưu ngoài `public`, kiểm tra policy khi tải
- **Ghi log – sao lưu:** log lỗi mail/tệp, lịch sử nghiệp vụ; khuyến nghị backup MySQL/storage định kỳ

**Hình ảnh gợi ý:** Sơ đồ “nhiều lớp bảo vệ”: Xác thực → Phân quyền → Policy → Kiểm soát dữ liệu → Ghi log.

**Lời dẫn:** “Bảo mật được thiết kế theo nhiều lớp, từ xác thực, phân quyền đến kiểm soát tệp và ghi log truy vết.”

---

## Slide 17 – Thiết kế giao diện

**Nội dung:** 15 màn hình chính:
- **Xác thực:** đăng nhập, đăng ký, quên mật khẩu, đặt lại mật khẩu, xác thực email
- **Không gian làm việc:** tổng quan, danh sách phiếu, tạo phiếu, chi tiết phiếu, thông báo, hồ sơ cá nhân
- **Quản trị:** người dùng, phòng ban, vị trí, nhóm xử lý

**Nguyên tắc thiết kế:**
- Tiếng Việt, bố cục sidebar + topbar + breadcrumb
- Design system dùng chung: badge trạng thái/ưu tiên, card, empty state, page header
- Responsive từ mobile đến desktop; bảng cuộn ngang, form chuyển một cột
- Phản hồi rõ ràng: thông báo thành công/lỗi, trạng thái rỗng, hướng dẫn nhập liệu
- Tương tác phía client bằng Alpine.js: dropdown, sidebar, tính ưu tiên trực tiếp

**Hình ảnh gợi ý:** Collage 6 ảnh: đăng nhập, tổng quan, danh sách phiếu, tạo phiếu, chi tiết phiếu, quản trị người dùng.

**Lời dẫn:** “Giao diện ưu tiên tiếng Việt, nhất quán và responsive, giúp người dùng không cần đào tạo nhiều.”

---

## Slide 18 – Hiện thực xác thực và phân quyền

**Nội dung:**
- Xây dựng trên **Laravel Breeze (Blade)**, Việt hóa toàn bộ
- Route tách riêng `routes/auth.php`: đăng nhập, đăng ký, quên/đặt lại mật khẩu, xác thực email, xác nhận mật khẩu, đăng xuất
- `DangNhapRequest` giới hạn 5 lần đăng nhập sai theo email + IP
- Sau đăng nhập kiểm tra `dang_hoat_dong`; middleware `EnsureUserIsActive` chặn tài khoản bị khóa
- Seed 4 vai trò – 12 quyền; Admin toàn quyền; Lead = Agent + `report.view`; Requester chỉ xem phiếu của mình
- Quyền tiêu biểu: `ticket.view.own`, `ticket.view.all`, `ticket.create`, `ticket.update`, `ticket.assign`, `ticket.close`, `ticket.reopen`, `ticket.internal-note`, `report.view`, `catalog.manage`, `user.manage`, `admin.manage`
- Policy kiểm tra phạm vi dữ liệu: `view` dùng `isVisibleTo`; `assign` yêu cầu quyền + staff; `internalNote` chặn requester
- Route quản trị bảo vệ bằng `permission:user.manage` / `permission:catalog.manage`

**Kết quả kiểm thử:** 13/13 kịch bản xác thực – phân quyền đạt.

**Hình ảnh gợi ý:** Bảng ma trận quyền 4 vai trò × 12 quyền; ảnh màn hình đăng nhập.

**Lời dẫn:** “Phân quyền không chỉ ở menu mà được kiểm tra ở middleware, policy và phạm vi dữ liệu của từng phiếu.”

---

## Slide 19 – Hiện thực quản lý phiếu yêu cầu

**Nội dung:**
- Model `PhieuYeuCau` cast enum trạng thái/ưu tiên/ảnh hưởng/khẩn cấp; quan hệ requester, assignee, comments, attachments, events, statusHistories
- `DichVuPhieuYeuCau::create()`: transaction, sinh mã, tính ưu tiên, gán nhóm mặc định, watcher, sự kiện, lịch sử, thông báo
- `nextCode()`: `TK-YYYY-NNNNNN`, dùng `lockForUpdate()` tránh trùng khi truy cập đồng thời
- `changeStatus()`: kiểm tra `canTransitionTo()`, đóng lịch sử cũ, cập nhật mốc thời gian, ghi sự kiện
- Danh sách phiếu: `visibleTo()`, eager loading, tìm kiếm mã/tiêu đề, lọc trạng thái/ưu tiên/danh mục/nhóm/người phụ trách, phân trang giữ query string
- Chi tiết phiếu: phân quyền `view`, lọc bình luận nội bộ theo vai trò, đánh dấu thông báo đã đọc

**Kết quả kiểm thử:** 20/20 kịch bản quản lý phiếu đạt (tạo P1–P4, lọc, phân công, chuyển trạng thái, đóng/mở lại, tệp).

**Hình ảnh gợi ý:** Ảnh dashboard, danh sách phiếu, form tạo phiếu, trang chi tiết; kèm snippet `nextCode()`.

**Lời dẫn:** “Phần cốt lõi nhất là service tạo phiếu và máy trạng thái, nơi mọi quy tắc nghiệp vụ được kiểm soát tập trung.”

---

## Slide 20 – Bình luận, ghi chú, tệp đính kèm và thông báo

**Bình luận – ghi chú:**
- Hai loại: `cong_khai` và `noi_bo`; requester chỉ thấy công khai, staff thấy cả hai
- Phản hồi công khai đầu tiên của staff ghi `phan_hoi_dau_luc` phục vụ đo SLA
- Ghi chú nội bộ kiểm tra policy `internalNote`

**Tệp đính kèm:**
- Tối đa 5 tệp/lần, mỗi tệp ≤ 5 MB, whitelist định dạng
- Lưu `storage/app/private/phieu/{id}`; tải xuống qua policy, kiểm tra tệp thuộc đúng phiếu
- Requester không được tải tệp của ghi chú nội bộ

**Thông báo:**
- Kênh `database` + `mail`; nội dung có tiêu đề, mã phiếu, liên kết
- Người nhận theo sự kiện: tạo phiếu → staff nhóm/Lead/Admin; phân công → assignee; đổi trạng thái → requester + assignee + team
- Loại trùng người nhận, loại người thực hiện và tài khoản không hoạt động; lỗi gửi mail chỉ ghi log
- Chuông topbar + trang `/thong-bao`, đánh dấu đã đọc/tất cả đã đọc

**Kết quả kiểm thử:** 12/12 kịch bản bình luận – tệp và 10/10 kịch bản thông báo đạt.

**Hình ảnh gợi ý:** Ảnh khu vực bình luận/ghi chú nội bộ, dropdown chuông thông báo.

**Lời dẫn:** “Cộng tác và thông báo giúp người dùng và bộ phận IT phối hợp minh bạch, có lưu vết và đúng người nhận.”

---

## Slide 21 – Quản trị dữ liệu nền và dữ liệu mẫu

**Quản trị:**
- **Người dùng:** CRUD, gán vai trò, phòng ban, vị trí, nhóm; khóa/mở khóa; không tự khóa/xóa mình; không xóa người đã có phiếu
- **Phòng ban – vị trí:** CRUD, tìm kiếm, phân trang; không xóa nếu còn người dùng/phiếu tham chiếu
- **Nhóm xử lý:** CRUD, trưởng nhóm tự động vào thành viên, đồng bộ pivot `la_truong_nhom`; không xóa nhóm còn phiếu chưa hoàn tất
- **Danh mục sự cố:** 2 cấp (8 cha + 22 con), gán nhóm mặc định; dùng khi tạo phiếu và lọc danh sách (hiện nạp qua seeder)

**Dữ liệu mẫu sau khi seed:**

| Nhóm dữ liệu | Số lượng |
|---|---:|
| Vai trò / Quyền | 4 / 12 |
| Người dùng | 7 (1 admin, 1 lead, 2 agent, 3 requester) |
| Phòng ban / Vị trí / Nhóm xử lý | 5 / 5 / 5 |
| Danh mục | 30 (8 cha + 22 con) |
| Phiếu demo | 7 (3 mới, 2 đang xử lý, 1 đã giải quyết, 1 đã đóng) |
| Bình luận / Sự kiện / Lịch sử trạng thái | 12 / 27 / 14 |
| Người theo dõi / Thông báo | 7 / 20 |

**Hình ảnh gợi ý:** Ảnh màn hình quản lý người dùng, nhóm xử lý; bảng số liệu seed.

**Lời dẫn:** “Dữ liệu mẫu được thiết kế đủ để demo tất cả vai trò, trạng thái và mức ưu tiên.”

---

## Slide 22 – Kiểm thử và kết quả

**Chiến lược kiểm thử:**
- Kiểm thử đơn vị: enum ưu tiên, chuyển trạng thái hợp lệ/không hợp lệ
- Kiểm thử chức năng: xác thực, phân quyền, tạo phiếu, phân công, bình luận, quản trị
- Kiểm thử thủ công theo từng vai trò trên giao diện thật
- Kiểm thử bảo mật cơ bản và kiểm thử hồi quy

**Kết quả: 70/70 kịch bản đạt**

| Nhóm kiểm thử | Số kịch bản | Kết quả |
|---|---:|---|
| Xác thực – phân quyền | 13 | Đạt |
| Quản lý phiếu | 20 | Đạt |
| Bình luận – ghi chú – tệp | 12 | Đạt |
| Thông báo | 10 | Đạt |
| Quản trị người dùng – dữ liệu nền | 15 | Đạt |

**Điểm nổi bật:**
- Chặn đúng các trường hợp biên: chuyển trạng thái sai, tệp > 5 MB/sai định dạng, email trùng, tài khoản bị khóa, truy cập trái quyền
- Dữ liệu demo nhỏ nên phản hồi nhanh; đã áp dụng phân trang, eager loading, index
- Giao diện hiển thị tốt trên desktop/mobile; badge trạng thái/ưu tiên rõ ràng

**Hình ảnh gợi ý:** Bảng kết quả kiểm thử dạng heatmap xanh “Đạt”; ảnh responsive mobile.

**Lời dẫn:** “Toàn bộ 70 kịch bản kiểm thử chính đều đạt, bao gồm cả các trường hợp biên và truy cập trái quyền.”

---

## Slide 23 – Kết quả, hạn chế và hướng phát triển

**Kết quả đạt được:**
- Tập trung hóa yêu cầu, mỗi phiếu có mã duy nhất và lịch sử đầy đủ
- Chuẩn hóa quy trình 8 trạng thái, kiểm tra chuyển trạng thái ở tầng service
- Tự động sinh mã, tính ưu tiên, gán nhóm, ghi lịch sử, gửi thông báo
- Phân quyền 4 vai trò – 12 quyền, kết hợp middleware + policy
- Cộng tác đầy đủ: bình luận, ghi chú nội bộ, tệp, timeline, thông báo database/email
- Giao diện tiếng Việt, responsive; dữ liệu mẫu sẵn sàng demo

**Hạn chế hiện tại:**
- Chưa có module báo cáo – thống kê KPI/SLA; quyền `report.view` đã khai báo nhưng chưa có giao diện
- Phân công còn thủ công; SLA chưa tính theo giờ hành chính/tạm dừng
- Chưa có đánh giá hài lòng, API/SSO, real-time, quét virus, mobile native
- Chưa có giao diện CRUD danh mục sự cố; danh mục hiện nạp qua seeder
- Chưa kiểm thử tải/pen-test; audit log quản trị chưa chi tiết

**Hướng phát triển:**
- Báo cáo KPI/SLA, biểu đồ, xuất Excel/PDF; đánh giá hài lòng sau khi đóng phiếu
- Tự động phân công theo tải công việc/kỹ năng; SLA nâng cao
- REST API, SSO/Active Directory, tích hợp ERP/LMS; real-time bằng Laravel Reverb
- Hoàn thiện CRUD danh mục, quét virus, PWA/mobile, CI/CD, audit log, AI gợi ý phân loại

**Hình ảnh gợi ý:** 3 cột “Đã làm – Hạn chế – Tiếp theo”, hoặc roadmap 3 giai đoạn.

**Lời dẫn:** “Sản phẩm đã đáp ứng các yêu cầu cốt lõi; các hạn chế còn lại đều có lộ trình mở rộng rõ ràng.”

---

## Slide 24 – Kết luận và Q&A

**Kết luận:**
- TicketIT giải quyết bài toán tiếp nhận – phân loại – phân công – xử lý – theo dõi yêu cầu hỗ trợ IT nội bộ
- Không chỉ CRUD mà mô hình hóa quy trình nghiệp vụ, phân quyền, tự động hóa và lưu vết
- Kiến trúc MVC + Service Layer + Policy + Enum tạo nền tảng dễ bảo trì, dễ mở rộng
- Sản phẩm sẵn sàng demo với 4 vai trò và dữ liệu mẫu

**Bài học kinh nghiệm:**
- Phân tích – thiết kế hệ thống và đặc tả ca sử dụng
- Thiết kế CSDL quan hệ, ràng buộc toàn vẹn và xử lý lịch sử
- Tách biệt trách nhiệm, transaction và bảo mật ứng dụng web
- Kiểm thử nhiều lớp và làm việc nhóm theo Sprint

**Tài khoản demo (mật khẩu chung `11111111`):**
`admin@ticket.it` · `lead@ticket.it` · `agent1@ticket.it` · `requester@ticket.it`

**Kịch bản demo gợi ý:** Requester tạo phiếu P1 → Agent phân công/đổi trạng thái → bình luận/ghi chú nội bộ → kiểm tra thông báo → Admin quản lý người dùng/nhóm.

**Tài liệu tham khảo:** giáo trình Kỹ nghệ phần mềm/Phân tích thiết kế hệ thống; Laravel, PHP, MySQL, Tailwind CSS, Alpine.js, Spatie Permission; OWASP Top 10.

**Xin chân thành cảm ơn quý thầy cô và các bạn!**
**Q&A**

**Hình ảnh gợi ý:** Ảnh dashboard + lời cảm ơn; có thể để mã QR nếu có.

**Lời dẫn:** “Em xin kết thúc phần trình bày; rất mong nhận được góp ý của quý thầy cô để tiếp tục hoàn thiện hệ thống.”

---

*Ghi chú: Nội dung trên được tóm tắt từ báo cáo đồ án `BaoCao.md` và đối chiếu với mã nguồn hiện tại. Khi dựng slide, nên chèn ảnh chụp màn hình thật của hệ thống và lược bớt chữ nếu cần.*

