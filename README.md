# MiniShop Admin - Phiếu 08: Migration & Seeder

Dự án MiniShop (phiên bản Laravel) - Bước chuyển đổi từ cơ sở dữ liệu tạo thủ công sang quản lý tự động bằng Git thông qua Migration và nạp dữ liệu mẫu bằng Seeder.

## 🎯 Mục tiêu đã hoàn thành (Phiếu 08)

- **Migration**: Thiết lập schema cho 2 bảng `categories` và `products` với khóa ngoại `cascadeOnDelete` và cột `sku` unique.
- **Model**: Tạo `Category` và `Product`, cấu hình mảng `$fillable` để chống lỗi Mass Assignment.
- **Seeder**: 
  - Tạo sẵn 3 danh mục cố định (Bàn phím, Chuột, Màn hình).
  - Khởi tạo 8 sản phẩm cốt lõi (CORE) và sinh ngẫu nhiên thêm 20 sản phẩm bằng thư viện Faker (Tổng: 28 sản phẩm).

## 🛠 Yêu cầu hệ thống
- PHP >= 8.2
- Composer
- XAMPP (MySQL)

## 🚀 Hướng dẫn cài đặt và chạy thử

**1. Clone dự án về máy**
```bash
git clone [https://github.com/Primeee9020398/cse485-ms-08.git](https://github.com/Primeee9020398/cse485-ms-08.git)
cd cse485-ms-08
