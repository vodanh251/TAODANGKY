@extends('Layouts.main')
@section('content')
    <h2>Đăng ký tài khoản</h2>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form method="POST" action="{{route('postRegister')}}" novalidate>
        @csrf
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
         @endif   
        <div class="mb-3">
            <label for="name" class="form-label">Tên đầy đủ</label>
            <input type="text" class="form-control"  name="name" value="{{old('name')}}" required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control"  value="{{old('email')}}" name="email" required>
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" id="password" name="password" required>
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
         <div class="mb-3">
            <label for="password" class="form-label"> Xác nhận Mật khẩu</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            @error('password_confirmation')
                <div class="text-danger">{{ $message }}</div>
            @enderror
     </div>
        <button type="submit" class="btn btn-primary">Đăng ký</button>
    </form>
@endsection