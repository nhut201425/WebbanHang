@extends("Layouts.master")
@section("content")
<div class="container mt-5">
<h2>Thêm Môn Học</h2>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<form action="{{ route('suamonhoc', $monhoc[0]->mamh) }}" method="POST">
@csrf
<div class="mb-3">
<label for="tenmh" class="form-label">Tên Môn Học</label>
<input type="text" class="form-control" id="tenmh" name="tenmh"value="{{ $monhoc[0]->tenmh }}" required>

@error('tenmh')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<div class="mb-3">
<label for="sotinchi" class="form-label">Số Tín Chỉ</label>
<input type="number" class="form-control" id="sotinchi"name="sotinchi" value="{{ $monhoc[0]->sotinchi }}" required>

@error('sotinchi')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<button type="submit" class="btn btn-primary">Cập Nhật</button>
</form>
</div>
@endsection