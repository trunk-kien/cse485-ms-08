<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MiniShop Admin')</title>
    <style>
        body { display: flex; margin: 0; font-family: sans-serif; height: 100vh; }
        .sidebar { width: 220px; background: #2c3e50; color: white; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { margin-top: 0; color: #ecf0f1; text-align: center; font-size: 1.5rem; border-bottom: 1px solid #34495e; padding-bottom: 15px;}
        .sidebar a { display: block; color: #bdc3c7; text-decoration: none; padding: 10px; margin-bottom: 5px; border-radius: 4px; }
        /* Active menu logic[cite: 3] */
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; font-weight: bold; border-left: 4px solid #3498db; }
        .main-content { flex: 1; padding: 20px; overflow-y: auto; background: #f8f9fa; }
        .header { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #ecf0f1; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        table, th, td { border: 1px solid #dee2e6; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f1f3f5; }
        .btn { display: inline-block; padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .btn-sm { padding: 4px 8px; font-size: 0.9em; background: #6c757d; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>MiniShop</h2>
        <!-- Phân biệt active menu bằng request()->routeIs()[cite: 3] -->
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
        <a href="{{ route('admin.about') }}" class="{{ request()->routeIs('admin.about') ? 'active' : '' }}">About</a>
        <hr style="border-color: #34495e; margin: 20px 0;">
        <a href="{{ route('admin.flash-demo') }}" style="color: #f39c12;">Test Flash Demo</a>
    </div>
    <div class="main-content">
        <div class="header">
            <!-- Vùng chứa tiêu đề trang[cite: 3] -->
            <h2>@yield('page_heading')</h2>
        </div>
        <!-- Nhúng Flash messages[cite: 3] -->
        @include('partials.flash')
        
        <!-- Vùng chứa nội dung chính[cite: 3] -->
        @yield('content')
    </div>
</body>
</html>