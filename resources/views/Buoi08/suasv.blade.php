@extends('Buoi08.Layouts.master')
@section('content')
<div class="container">
<h2>Cập nhật thông tin sinh viên</h2>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<form action="{{ route('postsuasv', $sinhvien->masv) }}" method="POST"enctype="multipart/form-data">
@csrf
<div class="mb-3">
<label for="masv" class="form-label">Mã sinh viên</label>
<input type="text" name="masv" class="form-control" value="{{ $sinhvien->masv }}" disabled>
</div>
<div class="mb-3">

<label for="hosv" class="form-label">Họ sinh viên</label>
<input type="text" name="hosv" class="form-control" value="{{ $sinhvien->hosv }}" required>
</div>
<div class="mb-3">
<label for="tensv" class="form-label">Tên sinh viên</label>
<input type="text" name="tensv" class="form-control" value="{{ $sinhvien->tensv }}" required>
</div>
<div class="mb-3">
<label for="phai" class="form-label">Phái</label>
<select name="phai" class="form-select" required>
<option value="Nam" {{ $sinhvien->phai == 'Nam' ? 'selected' : ''}}>Nam</option>
<option value="Nữ" {{ $sinhvien->phai == 'Nữ' ? 'selected' : ''}}>Nữ</option>
</select>
</div>
<div class="mb-3">
<label for="ngaysinh" class="form-label">Ngày sinh</label>
<input type="date" name="ngaysinh" class="form-control" value="{{old('date',$sinhvien->ngaysinh) }}" required>
</div>
<div class="mb-3">
<label for="noisinh" class="form-label">Nơi sinh</label>
<input type="text" name="noisinh" class="form-control" value="{{ $sinhvien->noisinh }}" required>
</div>
<div class="mb-3">
<label for="diachi" class="form-label">Địa chỉ</label>
<input type="text" name="diachi" class="form-control" value="{{ $sinhvien->diachi }}" required>
</div>
<div class="mb-3">
<label for="malop" class="form-label">Mã lớp</label>
<input type="text" name="malop" class="form-control" value="{{ $sinhvien->malop }}" required>
</div>
<div class="mb-3">
<label for="hocbong" class="form-label">Học bổng</label>
<input type="number" step="0.01" name="hocbong" class="form-control"value="{{ $sinhvien->hocbong }}">
</div>
<div class="mb-3">

<label for="hinh" class="form-label">Hình ảnh</label>
<input type="file" name="hinh" class="form-control">
@if($sinhvien->hinh)
<img src="{{ asset('Images/' . $sinhvien->hinh) }}" alt="Hình sinh viên"class="img-thumbnail mt-2" width="100">
@endif
</div>
<button type="submit" class="btn btn-primary">Cập nhật</button>
</form>
</div>
@endsection