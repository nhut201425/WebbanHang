@extends("Layouts.master")
@section("content")
<h2 class="mb-3">Danh Sách Môn Học</h2>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Mã Lớp</th>
<th>Tên Lớp</th>
<th>Mã Khoa</th>
<th>Giáo Viên Chủ Nhiệm</th>
<th>Sỉ Số</th>
<th>Học Phí</th>
<th>Hành động</th>
</tr>
</thead>
<tbody>
@foreach ($dslophoc as $lophoc)
<tr>
<td>{{$lophoc->malop}}</td>
<td>{{$lophoc->tenlop}}</td>
<td>{{$lophoc->makhoa}}</td>
<td>{{$lophoc->gvcn}}</td>
<td>{{$lophoc->siso}}</td>
<td>{{$lophoc->hocphi}}</td>
<td>
<a href="{{route("suamonhoc", $lophoc->malop) }}"class='btn btn-warning btn-sm'>Sửa</a>

<a href="{{route("xoamonhoc", $lophoc->malop)}}"class='btn btn-danger btn-sm' onclick='return confirm(\"Bạn có chắc chắn muốn xóa?\")'>Xóa</a>

</td>
</tr>
@endforeach
</tbody>
</table>
@endsection