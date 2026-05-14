@extends("Layouts.master")
@section("content")
<div class="container mt-5">
<h2>Thêm Lớp Học</h2>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<form action="{{ route('themlophoc', $lophoc[0]->malop) }}" method="POST">
@csrf
<div class="mb-3">
<label for="tenmh" class="form-label">Tên Lớp Học</label>
<input type="text" class="form-control" id="tenlop" name="tenlop" value="{{$lophoc[0]->tenlop}}"required>
@error('tenlop')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<div class="mb-3">
<label for="makhoa">Chọn Khoa:</label>
<select name="makhoa" required>
<option value="">-- Chọn Khoa --</option>
@foreach($khoas as $khoa)
<option value="{{ $khoa->makhoa }}" {{ $lophoc[0]->makhoa == $khoa->makhoa ? 'selected' : '' }}>{{ $khoa->tenkhoa }}
</option>
@endforeach
</select>
@error('makhoa')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<div class="mb-3">
<label class="form-label">Giáo Viên Chủ Nhiệm</label>
<input type="text" class="form-control" id="gvcn" name="gvcn"value="{{$lophoc[0]->gvcn}}"required>
@error('gvcn')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<div class="mb-3">
<label class="form-label">Số Tín Chỉ</label>

<input type="number" class="form-control" id="siso" name="siso"value="{{$lophoc[0]->siso}}" required>
@error('siso')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<div class="mb-3">

<label class="form-label">Học Phí</label>

<input type="number" class="form-control" id="hocphi" name="hocphi"value="{{$lophoc[0]->hocphi}}" required>
@error('hocphi')
<div class="text-danger">{{ $message }}</div>
@enderror
</div>
<button type="submit" class="btn btn-primary">Thêm</button>
</form>
</div>
@endsection