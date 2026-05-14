@extends('Buoi08.Layouts.master')
@section('title', 'Danh sách Sinh viên')
@section('content')
<a href="{{route('getthemsv')}}" class="btn btn-success mb-3">Thêm Sinh
viên</a>
<table class="table table-bordered">
<tr>
<th>Mã SV</th>
<th>Họ và Tên</th>
<th>Phái</th>
<th>Ngày Sinh</th>
<th>Nơi Sinh</th>
<th>Tên Lớp</th>
<th>Học Bổng</th>
<th>Hình</th>
<th>Thao tác</th>
</tr>
@foreach($sinhviens as $sv)
<tr>
<td>{{ $sv->masv }}</td>
<td>{{ $sv->hosv }} {{ $sv->tensv }}</td>
<td>{{$sv->phai}}</td>
<td>{{$sv->ngaysinh}}</td>
<td>{{$sv->noisinh}}</td>
<td>{{$sv->hocbong}}</td>
<td><img src="Images/{{$sv->hinh}}" alt="Hinh Sv" height="70"></td>
<td>

<a href="{{route('getsuasv',$sv->masv)}}" class="btn btn-primary">Sửa</a>

<form action="{{route('xoasv', $sv->masv)}}" method="POST"
style="display:inline">
@csrf

@method('DELETE')
<button class="btn btn-danger" onclick="return confirm('Xóa sinh viên này?')">Xóa</button>
</form>
</td>
</tr>
@endforeach
</table>
@endsection