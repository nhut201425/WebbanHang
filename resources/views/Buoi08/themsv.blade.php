@extends('Buoi08.Layouts.master')
@section('content')
<div class="container">
<h2>Thêm sinh viên</h2>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('postthemsv') }}" method="POST" enctype="multipart/form-data">

@csrf
<div class="mb-3">
<label for="hosv" class="form-label">Họ sinh viên</label>
<input type="text" name="hosv" class="form-control" required>
@error("hosv")
<div class="text-danger">{{$message}}</div>
@enderror
</div>
<div class="mb-3">
<label for="tensv" class="form-label">Tên sinh viên</label>
<input type="text" name="tensv" class="form-control" required>
</div>
<div class="mb-3">
<label for="phai" class="form-label">Phái</label>
<select name="phai" class="form-select" required>
<option value="Nam">Nam</option>
<option value="Nữ">Nữ</option>
</select>
</div>
<div class="mb-3">
<label for="ngaysinh" class="form-label">Ngày sinh</label>
<input type="date" name="ngaysinh" class="form-control" required>

</div>
<div class="mb-3">
<label for="noisinh" class="form-label">Nơi sinh</label>
<input type="text" name="noisinh" class="form-control" required>
</div>
<div class="mb-3">
<label for="diachi" class="form-label">Địa chỉ</label>
<input type="text" name="diachi" class="form-control" required>
</div>
<div class="mb-3">
<label for="malop" class="form-label">Mã lớp</label>
<input type="text" name="malop" class="form-control" required>
</div>
<div class="mb-3">
<label for="hocbong" class="form-label">Học bổng</label>
<input type="number" step="0.01" name="hocbong" class="form-control">
</div>
<div class="mb-3">
<label for="hinh" class="form-label">Hình ảnh</label>
<input type="file" name="hinh" class="form-control">
</div>
<button type="submit" class="btn btn-primary">Lưu</button>
</form>
</div>
@endsection