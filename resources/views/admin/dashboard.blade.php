@extends('layouts.admin')

@section('title', 'MiniShop Admin — Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
    <div style="background: white; padding: 20px; border-radius: 5px; border: 1px solid #dee2e6;">
        <p>Thống kê MiniShop (Dữ liệu giả P06):</p>
        <ul>
            <li>Số lượng Danh mục: <strong>{{ $stats['categories'] ?? 3 }}</strong></li>
            <li>Số lượng Sản phẩm: <strong>{{ $stats['products'] ?? 8 }}</strong></li>
            <li>Tổng giá trị kho: <strong>{{ number_format($stats['inventory_value'] ?? 41380000) }} VNĐ</strong></li>
        </ul>
    </div>
@endsection