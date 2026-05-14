@extends("frontend.layouts.master")
@section("content")
<!-- Page Content -->
<div class="container">

    <!-- slider -->
    <div class="row carousel-holder">
        <div class="col-md-2">
        </div>
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">Đăng ký tài khoản</div>
                <div class="panel-body">
                    @if(Session::get("thongbao"))
                    <div class="text-success">{{Session::get("thongbao")}}</div>
                    @endif
                    <form action="{{ route('dangky') }}" method="post">
                    @csrf
                    <div>
                    <label>Họ tên</label>

                    <input type="text" class="form-control" name="name" value="{{ old('name') }}">

                    @error("name")
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <br>
                    <div>
                    <label>Email</label>

                    <input type="email" class="form-control" name="email" value="{{ old('email') }}">

                    @error("email")
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <br>
                    <div>
                    <label>Nhập mật khẩu</label>

                    <input type="password" class="form-control" name="password" value="{{ old('password') }}">

                    @error("password")
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <br>
                    <div>
                    <label>Nhập lại mật khẩu</label>

                    <input type="password" class="form-control" name="passwordAgain" value="{{old('passwordAgain')}}">

                    @error("passwordAgain")
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <br>
                    <div>
                    <label>
                    <input type="checkbox" name="role" value="0"> Đăng ký với quyền Admin
                    @error("role")
                    <div class="text-danger">{{$message}}</div>
                    @enderror
                    </label>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-default">Đăng ký</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-2">
        </div>
    </div>
    <!-- end slide -->
</div>
<!-- end Page Content -->
@endsection
