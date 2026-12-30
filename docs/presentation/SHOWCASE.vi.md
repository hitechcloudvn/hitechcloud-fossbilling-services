<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Dịch vụ quản lý cho FOSSBilling"></p>

# Showcase: HiTechCloud Dịch vụ quản lý cho FOSSBilling

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Loại sản phẩm FOSSBilling giao Dịch vụ quản lý của HiTechCloud khi kích hoạt đơn.

Tải về: [PowerPoint](hitechcloud-fossbilling-services-vi.pptx) · [PDF](hitechcloud-fossbilling-services-vi.pdf)

## Kubernetes, CSDL, CDN và IP trong danh mục của bạn

| Trước đây | Với dự án này |
| --- | --- |
| Dịch vụ quản lý phải báo giá và mở bằng tay từng cái một | Bước kích hoạt tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại chỉ trả hoá đơn còn mở, không đặt lần hai |
| Khách không biết hoá đơn đang trả cho dịch vụ nào | Trang khách hiện dữ liệu dịch vụ lấy trực tiếp từ User API |

## Module FOSSBilling làm được gì

<img src="images/features-vi.png" alt="Đặt đơn khi kích hoạt; Trạng thái instance; Gia hạn; Nhập sản phẩm; Tạm ngưng minh bạch; Huỷ và xoá">

## Từ hoá đơn đã trả đến dịch vụ quản lý

<img src="images/flow-vi.png" alt="Kích hoạt đơn → Gửi đơn → Trả bằng số dư → Dịch vụ đã mở">

## Bên trong module FOSSBilling

| Thành phần | Nhiệm vụ |
| --- | --- |
| Service.php | Lớp loại sản phẩm, dựa trên BaseService của lõi |
| Api/Admin.php | Kiểm tra kết nối, nhập sản phẩm, thông tin, thao tác, đổi gói |
| Api/Client.php | Thông tin và thao tác; khách chỉ truy cập được đơn của mình |
| templates/ | Trang Twig cho cài đặt, cấu hình sản phẩm, trang quản trị và trang khách |
| manifest.json | Tên, phiên bản và yêu cầu của extension |

## Cài lên FOSSBilling

1. Giải nén zip phát hành vào modules/
2. Kích hoạt HiTechCloud Managed & Network Services trong Extensions
3. Đặt OTE sandbox, token, markup rồi bấm Test connection
4. Nhập sản phẩm, soát lại rồi bật những gì bạn bán

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-services-vX.Y.Z.zip \
  -d modules/

# Admin > Extensions > activate
#   HiTechCloud Managed & Network Services
# module settings: OTE sandbox, token, markup
# Test connection, then Import products
```

## Cần kiểm tra trước khi bán

- **Chưa cài thử vào FOSSBilling.** Lời gọi API đã chạy trên OTE. Module Cloud Server sinh từ cùng lõi đã thử trên FOSSBilling 0.8.9
- **Yêu cầu.** FOSSBilling 0.8.x, PHP 8.3+, tài khoản HiTechCloud có token cá nhân và đủ số dư
- **Đổi gói qua API.** FOSSBilling không có hook nâng cấp: gọi phương thức change_package trong admin API của module
- **API không có tạm ngưng.** Dịch vụ HiTechCloud vẫn chạy và vẫn tính tiền cho bạn, kể cả khi FOSSBilling báo đã tạm ngưng

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-fossbilling-services-vi.pdf)
