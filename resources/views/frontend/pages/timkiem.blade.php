@extends("frontend.layouts.master")
@section("content")
<?php
function doimau($str, $tukhoa)
{
    return str_ireplace($tukhoa, "<span style='color:red;background-color:yellow'>$tukhoa</span>", $str);
}
?>
<!-- Page Content -->
<div class="container">
        <div class="row">
            <div class="col-md-3 ">
                @include("frontend.layouts.menu")
            </div>

            <div class="col-md-9 ">
                <div class="panel panel-default">
                    <div class="panel-heading" style="background-color:#337AB7; color:white;">
                        <h4><b>Tìm Kiếm {{$tukhoa}}</b></h4>
                    </div>

                    @if(count($tintucs)>0)
                    @foreach($tintucs as $tt)
                    <div class="row-item row">
                    <div class="col-md-3">
                    @php ($tkd = $tt->TenKhongDau!=""? $tt->TenKhongDau:"Khong-Dau")
					<a href="{{ route('tintuc',[$tt->id, $tkd]) }}">
                    <br>
                    <img width="200px" height="200px" class="img-responsive"src="upload/tintuc/{{$tt->Hinh}}" alt="Hình">

                    </a>
                    </div>
                    <div class="col-md-9">
                        <h3>{!! doimau($tt->TieuDe,$tukhoa) !!}</h3>
                        <p>{!! doimau($tt->TomTat,$tukhoa) !!}</p>
                        <a class="btn btn-primary" href="{{ route('tintuc', [$tt->id, $tkd])}}">Chi Tiết<span class="glyphicon glyphicon-chevron-right"></span></a>
                    </div>
                    <div class="break"></div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    {{ $tintucs->appends(['tukhoa' => $tukhoa])->links() }}
                    <!-- /.row -->
                    @else
                    <h3>Không tìm thấy tin tức</h3>
                    @endif
                </div>
            </div> 

        </div>

</div>
    <!-- end Page Content -->
    @endsection
