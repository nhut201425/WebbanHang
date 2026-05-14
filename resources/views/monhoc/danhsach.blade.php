@extends("Layouts.master")
@section("content")
<h2 class="mb-3">Danh Sách Môn Học</h2>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Mã MH</th>
<th>Tên MH</th>
<th>Số Tín Chỉ</th>
<th>Hành động</th>
</tr>
</thead>
<tbody>
@foreach ($dsmonhoc as $monhoc)
<tr>
<td>{{$monhoc->mamh}}</td>
<td>{{$monhoc->tenmh}}</td>
<td>{{$monhoc->sotinchi}}</td>
<td>
<a href="{{route("suamonhoc", $monhoc->mamh) }}"class='btn btn-warning btn-sm'>Sửa</a>

<a href="{{route("xoamonhoc", $monhoc->mamh)}}"class='btn btn-danger btn-sm' onclick='return confirm(\"Bạn có chắc chắn muốn
xóa?\")'>Xóa</a>

</td>
</tr>
@endforeach
</tbody>
</table>
@endsection