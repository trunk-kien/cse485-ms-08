@extends('layouts.admin')

@section('title', 'MiniShop Admin — About')
@section('page_heading', 'Giới thiệu (About)')

@section('content')
    <div style="background: white; padding: 20px; border-radius: 5px; border: 1px solid #dee2e6;">
        <p>Phiên bản MiniShop sử dụng Blade Layout (@extends, @section, @yield)[cite: 3].</p>
        <p>Trang này chia sẻ cấu trúc giao diện chung với các trang khác mà không cần lặp lại mã nguồn HTML của thanh điều hướng (sidebar).</p>
    </div>
@endsection