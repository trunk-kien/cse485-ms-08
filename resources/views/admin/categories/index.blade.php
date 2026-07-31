@extends('layouts.admin')

@section('title', 'MiniShop Admin — Categories')
@section('page_heading', 'Quản lý Danh mục')

@section('content')
    <a href="{{ route('admin.categories.create') }}" class="btn">Thêm mới</a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- fake data P07; thay Eloquent P09–11[cite: 3] -->
            <tr>
                <td>1</td>
                <td>Điện thoại</td>
                <td>Thiết bị di động thông minh</td>
                <td><a href="#" class="btn btn-sm">Sửa</a> | <a href="#" class="btn btn-sm" style="background:#dc3545;">Xóa</a></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Laptop</td>
                <td>Máy tính xách tay</td>
                <td><a href="#" class="btn btn-sm">Sửa</a> | <a href="#" class="btn btn-sm" style="background:#dc3545;">Xóa</a></td>
            </tr>
        </tbody>
    </table>
@endsection