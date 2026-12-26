# Khoẻ Store Laravel

Bài quản lý bán hàng full-stack viết bằng Laravel 13, Blade, Bootstrap 5.3 và SQLite.

## Chức năng

- Dashboard thống kê tồn kho, đơn đang xử lý và doanh thu
- CRUD sản phẩm có Form Request validation
- Tìm kiếm, lọc theo danh mục và phân trang
- Cập nhật trạng thái đơn hàng
- Eloquent model, migration, factory, seeder và feature test
- Responsive cho máy tính và điện thoại

## Chạy project

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Mở `http://127.0.0.1:8000`.

## Kiểm tra

```powershell
php artisan test
npm run build
```
