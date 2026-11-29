
@extends('layouts.admin')

@section('title', 'Tổng quan hệ thống')

@section('content')

    <h1>Tổng quan hệ thống</h1>

    <p>
        Xin chào, {{ auth()->user()->name }}!
    </p>

    @if (auth()->user()->coVaiTro('admin'))
        <p>Bạn đang sử dụng quyền quản trị viên.</p>
    @elseif (auth()->user()->coVaiTro('nhan_vien'))
        <p>Bạn đang sử dụng quyền nhân viên.</p>
    @elseif (auth()->user()->coVaiTro('giao_hang'))
        <p>Bạn đang sử dụng quyền nhân viên giao hàng.</p>
    @endif

@endsection
