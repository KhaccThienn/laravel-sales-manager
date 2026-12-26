# Khoẻ Store Laravel

Bài quản lý bán hàng full-stack viết bằng Laravel 13, Blade, Bootstrap 5.3 và SQLite.

[Tài liệu Word về nghiệp vụ, kiến trúc và luồng lưu trữ của cả hai ứng dụng](kien-truc-va-nghiep-vu-quan-ly-ban-hang.docx)

## Chức năng

- Dashboard thống kê tồn kho, đơn đang xử lý và doanh thu
- Quản lý danh mục và CRUD sản phẩm có Form Request validation
- Tìm kiếm, lọc theo danh mục và phân trang
- Giỏ hàng theo phiên, chốt đơn và trừ tồn trong giao dịch, hoàn tồn khi hủy
- Eloquent model, migration, factory, seeder và feature test
- Giao diện kính mờ responsive cho máy tính và điện thoại

## Chạy project

```powershell
composer install
npm install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
# Chỉ tạo khóa nếu cấu hình local chưa có khóa:
if (Select-String -Path .env -Pattern '^APP_KEY=\s*$' -Quiet) { php artisan key:generate }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate
# Chỉ chạy khi khởi tạo dữ liệu mẫu trên cơ sở dữ liệu trống:
# php artisan db:seed
npm run build
php artisan serve
```

Mở `http://127.0.0.1:8000`.

Chạy `php artisan key:generate` khi thiết lập khóa riêng lần đầu. Giữ khóa hiện có nếu đang dùng cơ sở dữ liệu và phiên làm việc cũ.

## Kiểm tra

```powershell
php artisan test
npm run build
```
