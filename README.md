# IUH SHOP - Website Bán Hàng Thời Trang

## Giới thiệu
Website bán hàng thời trang với đầy đủ chức năng quản lý sản phẩm, đặt hàng và thống kê doanh thu.

## Công nghệ sử dụng
- **Backend:** PHP 8.0+
- **Database:** MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** Apache (XAMPP)

## Cấu trúc thư mục
```
iuhshop/
├── admin/                      # Trang quản trị
│   ├── index.php              # Trang chính admin
│   ├── login.php              # Đăng nhập admin
│   ├── dashboard.php          # Dashboard
│   ├── orders.php             # Quản lý đơn hàng
│   ├── order_detail.php       # Chi tiết đơn hàng
│   ├── statistics.php         # Thống kê
│   └── style.css              # CSS admin
├── assets/                     # Tài nguyên
│   ├── images/                # Hình ảnh
│   ├── *.css                  # File CSS
│   └── ...
├── config/                     # Cấu hình
│   └── database.php           # Kết nối database
├── controllers/                # Controllers
│   ├── HomeController.php     # Controller chính
│   └── OrderController.php    # Controller đơn hàng
├── models/                     # Models
│   ├── User.php               # Model user
│   ├── Product.php            # Model sản phẩm
│   ├── Order.php              # Model đơn hàng
│   ├── Post.php               # Model bài viết
│   ├── Forum.php              # Model forum
│   └── Comment.php            # Model comment
├── views/                      # Views
│   ├── layout/                # Layout chung
│   ├── home.php               # Trang chủ
│   ├── login.php              # Đăng nhập
│   ├── register.php           # Đăng ký
│   ├── chitietsanpham.php     # Chi tiết sản phẩm
│   ├── giohang.php            # Giỏ hàng
│   ├── checkout.php           # Thanh toán
│   └── ...
├── index.php                   # File chính
├── process_order.php          # Xử lý đơn hàng
├── order_success.php          # Đặt hàng thành công
├── my_orders.php              # Đơn hàng của tôi
├── order_detail.php           # Chi tiết đơn (user)
├── database_update.sql        # Script cập nhật DB
└── HUONG_DAN_TEST_DAY_DU.md  # Hướng dẫn test

```

## Chức năng chính

### Phần User (8 chức năng)
1. ✅ **Đăng ký tài khoản** - Tạo tài khoản mới
2. ✅ **Đăng nhập** - Đăng nhập vào hệ thống
3. ✅ **Trang chủ** - Xem danh sách sản phẩm, lọc theo loại
4. ✅ **Chi tiết sản phẩm** - Xem thông tin chi tiết sản phẩm
5. ✅ **Giỏ hàng** - Thêm, xóa, cập nhật giỏ hàng
6. ✅ **Mua ngay** - Thanh toán nhanh 1 sản phẩm
7. ✅ **Thanh toán** - Đặt hàng và nhập thông tin giao hàng
8. ✅ **Xem đơn hàng** - Theo dõi đơn hàng đã đặt

### Phần Admin (2 chức năng)
9. ✅ **Quản lý đơn hàng**
   - Xem danh sách đơn hàng
   - Lọc theo trạng thái
   - Xem chi tiết đơn hàng
   - Cập nhật trạng thái (Chờ xử lý → Đang xử lý → Đang giao → Hoàn thành)
   - Hủy đơn hàng

10. ✅ **Thống kê đơn hàng**
    - Tổng quan (tổng đơn, doanh thu, giá trị TB)
    - Phân bổ theo trạng thái (biểu đồ %)
    - Doanh thu theo tháng (bảng + biểu đồ cột)
    - Top 10 sản phẩm bán chạy

### Tính năng bổ sung
- ✅ Giới thiệu & Blog
- ✅ Forum thảo luận
- ✅ Responsive design
- ✅ Bảo mật phân quyền admin

## Cài đặt

### 1. Yêu cầu hệ thống
- XAMPP (Apache + MySQL)
- PHP 8.0 trở lên
- Trình duyệt web hiện đại

### 2. Các bước cài đặt

**Bước 1: Clone/Download project**
```bash
# Đặt vào thư mục htdocs của XAMPP
C:/xampp/htdocs/iuhshop/
```

**Bước 2: Tạo database**
1. Mở phpMyAdmin: `http://localhost/phpmyadmin`
2. Tạo database mới tên `iuhshop`
3. Import file SQL có sẵn (nếu có) hoặc chạy script tạo bảng

**Bước 3: Chạy script cập nhật**
1. Vào phpMyAdmin
2. Chọn database `iuhshop`
3. Click tab "SQL"
4. Copy nội dung file `database_update.sql`
5. Click "Go"

**Bước 4: Cấu hình database**
Mở file `config/database.php` và kiểm tra:
```php
$host = "localhost";
$dbname = "iuhshop";
$username = "root";
$password = ""; // Để trống với XAMPP
```

**Bước 5: Khởi động server**
1. Mở XAMPP Control Panel
2. Start Apache và MySQL
3. Truy cập: `http://localhost/iuhshop/`

### 3. Tạo tài khoản Admin
Chạy SQL sau trong phpMyAdmin:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@dprime.com';
```

Hoặc đăng ký tài khoản mới và cập nhật role thành admin.

## Sử dụng

### Đăng nhập User
- Đăng ký tài khoản mới tại: `index.php?page=register`
- Hoặc dùng tài khoản có sẵn trong database

### Đăng nhập Admin
- URL: `http://localhost/iuhshop/admin/login.php`
- Email: `admin@dprime.com`
- Password: `123456`

## Hướng dẫn test
Xem file chi tiết: **[HUONG_DAN_TEST_DAY_DU.md](HUONG_DAN_TEST_DAY_DU.md)**

## Database Schema

### Bảng chính
- `users` - Thông tin người dùng
- `products` - Sản phẩm
- `orders` - Đơn hàng
- `order_items` - Chi tiết đơn hàng
- `posts` - Bài viết blog
- `forum_posts` - Bài viết forum
- `forum_comments` - Comment forum
- `comments` - Comment bài viết

### Quan hệ
```
users (1) ----< (n) orders
orders (1) ----< (n) order_items
products (1) ----< (n) order_items
users (1) ----< (n) forum_posts
users (1) ----< (n) comments
```

## Trạng thái đơn hàng

```
pending (Chờ xử lý)
    ↓
processing (Đang xử lý)
    ↓
shipping (Đang giao hàng)
    ↓
completed (Hoàn thành)

Có thể hủy ở bất kỳ bước nào:
    → cancelled (Đã hủy)
```

## Screenshots

### Trang chủ
- Hiển thị danh sách sản phẩm
- Lọc theo loại (Áo, Quần, Giày)
- Sản phẩm bán chạy

### Giỏ hàng
- Danh sách sản phẩm đã chọn
- Tính tổng tiền tự động
- Xóa sản phẩm

### Thanh toán
- Form nhập thông tin giao hàng
- Xem lại đơn hàng
- Chọn phương thức thanh toán

### Admin - Quản lý đơn hàng
- Bảng danh sách đơn hàng
- Lọc theo trạng thái
- Cập nhật trạng thái

### Admin - Thống kê
- Dashboard tổng quan
- Biểu đồ doanh thu theo tháng
- Top sản phẩm bán chạy

## Xử lý lỗi

### Lỗi kết nối database
```
Error: SQLSTATE[HY000] [1045] Access denied
```
**Giải pháp:** Kiểm tra username/password trong `config/database.php`

### Lỗi session
```
Warning: session_start()
```
**Giải pháp:** Đảm bảo không có output trước `session_start()`

### Lỗi 404
```
Page not found
```
**Giải pháp:** Kiểm tra đường dẫn file và routing trong `index.php`

## Bảo mật

- ✅ Mật khẩu được mã hóa MD5
- ✅ Kiểm tra đăng nhập trước khi truy cập trang admin
- ✅ Phân quyền user/admin
- ✅ Validate input form
- ✅ Prepared statements (PDO) chống SQL Injection

## Tối ưu hóa

### Performance
- Sử dụng PDO với prepared statements
- Index các cột thường query (id, email, status)
- Lazy loading hình ảnh

### UX/UI
- Responsive design
- Loading states
- Error messages rõ ràng
- Confirmation dialogs

## Phát triển thêm

### Tính năng có thể thêm
- [ ] Tìm kiếm sản phẩm
- [ ] Đánh giá sản phẩm
- [ ] Wishlist
- [ ] Mã giảm giá
- [ ] Thanh toán online (VNPay, Momo)
- [ ] Email thông báo
- [ ] Chat support
- [ ] Export báo cáo Excel/PDF
- [ ] Quản lý sản phẩm (CRUD)
- [ ] Quản lý user

## Liên hệ & Hỗ trợ

- **Email:** admin@dprime.com
- **Phone:** 0398278164

## License
MIT License - Tự do sử dụng cho mục đích học tập

---

**Phát triển bởi:** Nhóm sinh viên IUH
**Năm:** 2026
**Môn:** Phát triển Web
