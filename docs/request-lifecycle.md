# Vòng đời Request trong Laravel (Ví dụ: /admin/products)

```text
Browser (Gửi GET request /admin/products)
    │
    ▼
public/index.php (Front Controller nhận mọi request)
    │
    ▼
Khởi động hệ thống (Bootstrap + Middleware)
    │
    ▼
routes/web.php (Tìm thấy URI /admin/products khớp với name 'admin.products.index')
    │
    ▼
ProductController@index (Gọi action index của Controller)
    │
    ▼
Controller trả về: return view('admin.products')
    │
    ▼
Laravel biên dịch file Blade thành HTML thuần
    │
    ▼
HTML trả về hiển thị trên Browser