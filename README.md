# Kyanon KFresh Trainee Test 2026.

## Yêu cầu hệ thống

- PHP >= 8.0

---

## Cách chạy file

### 1. Chạy trực tiếp trên terminal (CLI)

```bash
php Solution.php
```

### 2. Chạy qua trình duyệt (Web Server)

```bash
# Khởi động PHP built-in server
php -S localhost:8000

# Truy cập trình duyệt
http://localhost:8000/Solution.php
```

---

## Các bước thực hiện

### Bước 1 — Định nghĩa lớp `Product`

Tạo class `Product` với 4 thuộc tính private: `id`, `name`, `price`, `category`.

- Sử dụng **constructor** để khởi tạo giá trị.
- Cung cấp **getters/setters** để truy cập và cập nhật thuộc tính.
- Thêm method `withPrice(float $newPrice)` để tạo bản sao sản phẩm với giá mới (immutable pattern).
- Implement `__toString()` để hiển thị thông tin sản phẩm dạng chuỗi có định dạng.

### Bước 2 — Hàm `filterProductsByCategory()`

```php
function filterProductsByCategory(array $products, string $categoryName): array
```

- Duyệt qua danh sách sản phẩm và so sánh `category` với tên danh mục cần tìm.
- So sánh **không phân biệt hoa/thường** (`strtolower`).
- Trả về `$products` gốc nếu `$categoryName` rỗng.

### Bước 3 — Hàm `applyDiscount()`

```php
function applyDiscount(array $products, float $percent): array
```

- Kiểm tra `$percent` hợp lệ trong khoảng `0–100`, ném `InvalidArgumentException` nếu sai.
- Tính giá mới: `newPrice = price × (1 - percent / 100)`.
- Trả về **danh sách mới** (không thay đổi dữ liệu gốc).

### Bước 4 — Demo

Tạo 6 sản phẩm thuộc 3 danh mục: `Điện thoại`, `Laptop`, `Phụ kiện` và minh họa:

| Demo                 | Mô tả                         |
| -------------------- | ----------------------------- |
| In tất cả sản phẩm   | Hiển thị toàn bộ danh sách    |
| Lọc `Điện thoại`     | 2 sản phẩm                    |
| Lọc `Laptop`         | 2 sản phẩm                    |
| Giảm giá 20% toàn bộ | Danh sách mới với giá đã giảm |

---

## Kết quả mẫu (CLI)

```
========== DANH SÁCH TẤT CẢ SẢN PHẨM ==========
ID: 1 | Tên: iPhone 15 Pro Max | Giá: 34.990.000 VND | Danh mục: Điện thoại
ID: 2 | Tên: Samsung Galaxy S24 | Giá: 27.990.000 VND | Danh mục: Điện thoại
ID: 3 | Tên: MacBook Pro M3    | Giá: 52.990.000 VND | Danh mục: Laptop
ID: 4 | Tên: Dell XPS 15       | Giá: 42.990.000 VND | Danh mục: Laptop
ID: 5 | Tên: AirPods Pro 2     | Giá: 6.490.000 VND  | Danh mục: Phụ kiện
ID: 6 | Tên: Sony WH-1000XM5   | Giá: 8.490.000 VND  | Danh mục: Phụ kiện

========== SẢN PHẨM SAU KHI GIẢM GIÁ 20% ==========
ID: 1 | Tên: iPhone 15 Pro Max | Giá: 27.992.000 VND | Danh mục: Điện thoại
...
```
