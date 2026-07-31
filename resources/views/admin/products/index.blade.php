@extends('layouts.admin')

@section('title', 'MiniShop Admin — Products')
@section('page_heading', 'Quản lý Sản phẩm')

@section('content')
    <a href="{{ route('admin.products.create') }}" class="btn">Thêm mới</a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- fake data P07; thay Eloquent P09–11[cite: 3] -->
            <tr>
                <td>1</td>
                <td>iPhone 16 Pro Max</td>
                <td>Điện thoại</td>
                <td>34,990,000</td>
                <td><a href="#" class="btn btn-sm">Sửa</a> | <a href="#" class="btn btn-sm" style="background:#dc3545;">Xóa</a></td>
            </tr>
            <tr>
                <td>2</td>
                <td>MacBook Air M3</td>
                <td>Laptop</td>
                <td>27,990,000</td>
                <td><a href="#" class="btn btn-sm">Sửa</a> | <a href="#" class="btn btn-sm" style="background:#dc3545;">Xóa</a></td>
            </tr>
        </tbody>
    </table>
@endsection