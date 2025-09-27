@extends('layouts.main')

@section('content')
<div class="container">

    <h1>Trang chủ</h1>
    <p>Đây là nội dung giới thiệu trang web của bạn.</p>


    <img src="{{ asset('image/bn1.png') }}" alt="Banner" style="width:100%;max-width:600px;">
    <h2>Tin tức mới</h2>
    <ul>
        <li>Bản cập nhật tính năng A</li>
        <li>Sự kiện khuyến mãi B</li>
    </ul>
</div>
@endsection
