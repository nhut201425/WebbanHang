@extends("admin/layout")
@section("content")
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Sản Phẩm <small>Cập Nhật</small></h1>
    </div>

    <div class="col-lg-7" style="padding-bottom:120px">
        <form action="{{route('editproduct', $product->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Tên Sản Phẩm</label>
                <input class="form-control" name="name" value="{{$product->name}}"/>
                @error("name")
                <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Giá</label>
                <input class="form-control" name="unit_price" value="{{$product->unit_price}}" type="number"/>
                @error("unit_price")
                <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Loại Sản Phẩm</label>
                <select class="form-control" name="id_type">
                    @foreach($dsloai as $id_type)
                    <option value="{{$id_type->id}}" {{$product->id_type == $id_type->id ? 'selected' : ''}}>{{$id_type->name}}</option>
                    @endforeach
                </select>
                @error("id_type")
                <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Hình Sản Phẩm</label>
                <div>
                    <img src="{{ asset('image/product/' . $product->image) }}" width="150"/>
                    <input type="hidden" name="fileold" value="{{$product->image}}"/>
                </div>
                <input type="file" class="form-control" name="image"/>
                @error("image")
                <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea class="form-control" name="description">{{$product->description}}</textarea>
                @error("description")
                <div class="text-danger">{{$message}}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Cập Nhật</button>
        </form>
    </div>
</div>
@endsection
