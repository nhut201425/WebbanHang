@extends("admin/layout")
@section("content")
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Sản Phẩm <small>Danh Sách</small></h1>
    </div>

    <table class="table table-striped table-bordered table-hover">
        <thead>
        <tr align="center">
            <th>ID</th>
            <th>Tên Sản Phẩm</th>
            <th>Giá</th>
            <th>Loại</th>
            <th>Hình</th>
            <th>Hành Động</th>
        </tr>
        
        </thead>
        <tbody>
        @foreach($dssp as $p)
        <tr class="odd gradeX" align="center">
            <td>{{$p->id}}</td>
            <td>{{$p->name}}</td>
            <td>{{number_format($p->unit_price)}} đ</td>
            <td>{{ $p->loaiSanPham->name ?? 'Không có loại' }}</td>
            <td><img src="{{ asset('image/product/' . $p->image) }}" height="70"></td>
            <td class="center">
                <a class="btn btn-danger" href="{{route('deleteproduct', $p->id)}}"><i class="fa fa-trash-o fa-fw"></i> Xoá</a>
                <a class="btn btn-info" href="{{route('editproduct', $p->id)}}"><i class="fa fa-pencil fa-fw"></i> Sửa</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

    <div class="row">{{$dssp->links()}}</div>
</div>
@endsection
