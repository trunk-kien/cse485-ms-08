@extends('layouts.admin')

@section('title', 'Thêm Danh mục mới')
@section('page_heading', 'Thêm Danh mục mới (Placeholder)')

@section('content')
    <div style="background: white; padding: 20px; border-radius: 5px; border: 1px solid #dee2e6;">
        <p>Đây là trang dùng để thiết kế Form thêm mới (sẽ tích hợp ở các phiếu sau). Form này chắc chắn sẽ phải có `@csrf` theo chuẩn bảo mật của Laravel[cite: 3].</p>
        <a href="{{ route('admin.categories.index') }}" class="btn" style="background: #6c757d;">Quay lại</a>
    </div>
@endsection