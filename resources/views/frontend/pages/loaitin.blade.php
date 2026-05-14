<!-- Page Content -->
 @extends("frontend.layouts.master")
 @section("content")
<div class="container">
        <div class="row">
            <div class="col-md-3 ">
                @include("frontend.layouts.menu")
            </div>

            <div class="col-md-9 ">
                <div class="panel panel-default">
                    <div class="panel-heading" style="background-color:#337AB7; color:white;">
                        <h4><b>{{$loaitin->TenTen}}</b></h4>
                    </div>

                    @foreach($tintucs as $tt)
                    <div class="row-item row">
                    <div class="col-md-3">
                    @php ($tkd = $tt->TenKhongDau!=""? $tt->TenKhongDau:"Khong-Dau")
					<a href="{{ route('tintuc',[$tt->id, $tkd]) }}">
                    <br>
                    <img width="200px" height="200px" class="img-responsive"src="upload/tintuc/{{$tt->Hinh}}" alt="HìnhHình">

                    </a>
                    </div>
                    <div class="col-md-9">
                    <h3>{{ $tt->TieuDe }}</h3>
                    <p>{{ $tt->TomTat }}</p>
                    <a class="btn btn-primary" href="{{ route('tintuc',[$tt->id, $tkd]) }}">View Project <span

                    class="glyphicon glyphicon-chevron-right"></span></a>

                    </div>
                    <div class="break"></div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    {{ $tintucs->links() }}
                    <!-- /.row -->

                </div>
            </div> 

        </div>

</div>
    <!-- end Page Content -->
    @endsection
