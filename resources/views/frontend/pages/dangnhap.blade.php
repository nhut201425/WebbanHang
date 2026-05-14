@extends("frontend.layouts.master")
@section("content")
<!-- Page Content -->
<div class="container">

    <!-- slider -->
    <div class="row carousel-holder">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">Đăng nhập</div>
                <div class="panel-body">
                    @if($message=Session::get("thongbao"))
                    <div class="text-danger">
                    {{ $message }}
                    </div>
                    @endif
                    <form action="{{route( 'dangnhap') }}" method="post">
                        @csrf
                        <div>
                        <label>Email</label>
                        <input type="email" class="form-control" name="email">
                        @error("email")
                        <div class="text-danger">{{$messagge}}</div>
                        @enderror
                        </div>
                        <br/>
                        <div>
                        <label>Mật khẩu</label>
                        <input type="password" class="form-control" name="password">
                        @error("password")
                        <div class="text-danger">{{$message}}</div>
                        @enderror
                        </div>
                        <br>
                        <button type="sumit" class="btn btn-default">Đăng nhập</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4"></div>
    </div>
    <!-- end slide -->
</div>
<!-- end Page Content -->
@endsection
