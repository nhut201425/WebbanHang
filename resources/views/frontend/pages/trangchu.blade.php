@extends("frontend.layouts.master")
@section("content")
<div class="container">

    	<!-- slider -->
    	@include("frontend.layouts.slide")
        <!-- end slide -->

        <div class="space20"></div>


        <div class="row main-left">
            <div class="col-md-3 ">
            @include("frontend.layouts.menu")
            </div>

            <div class="col-md-9">
	            <div class="panel panel-default">            
	            	<div class="panel-heading" style="background-color:#337AB7; color:white;" >
	            		<h2 style="margin-top:0px; margin-bottom:0px;">Laravel Tin Tức</h2>
	            	</div>

	            	<div class="panel-body">
	            		<!-- item -->
						@foreach($theloai as $tl)
						@if(count($tl->loaitins)>0)
					    <div class="row-item row">
		                	<h3>
								<a href="{{ route('loaitin', [$tl->loaitins[0]->id, $tl->loaitins[0]->TenKhongDau]) }}">{{$tl->Ten}}</a> |
								@foreach($tl->loaitins as $lt)
								<small><a href="{{ route('loaitin', [$lt->id, $lt->TenKhongDau]) }}"><i>{{$lt->Ten}}</i></a>/</small>
								@endforeach
		                    @if(count($lt->tintucs)>1)
							@php ($data = $lt->tintucs->where("NoiBat","=",1)->sortByDesc('id')->take(5))
							<!-- lấy ra 1 mục tin hiện cột bên trái, hàm shift trả về dữ liệu kiểu mảng-->
							@php ($tin1 = $data->shift())
		                	<div class="col-md-8 border-right">
		                		<div class="col-md-5">
									@php ($tkd = ($tin1['TenKhongDau']!=""? $tin1['TenKhongDau']:"Khong-Dau"))
			                        <a href="{{ route('tintuc',[$tin1['id'],$tkd]) }}">
										@if (isset($tin1["Hinh"]))
										<img class="img-responsive" src="upload/tintuc/{{$tin1['Hinh']}}" alt="{{ $tin1['Hinh'] }}">
										@else
										<img class="img-responsive" src="image/320x150.png" alt="Hình">
										@endif
			                        </a>
			                    </div>

			                    <div class="col-md-7">
									<h3>{{isset($tin1['TieuDe'])? $tin1['TieuDe']:"Chưa có tiêu đề"}}</h3>
									<p>{{ isset($tin1["tomtat"])? $tin1['Tomtat']:"Chưa có Tóm Tắt" }}.</p>
									<a class="btn btn-primary" href="{{ route('tintuc',[$tin1['id'],$tkd]) }}">Xem thêm<span class="glyphicon glyphicon-chevron-right"></span> </a>
								</div>

		                	</div>
		                    

							<div class="col-md-4">
								@foreach($data as $tt)
								@php ($tkd = $tt->TenKhongDau!=""? $tt->TenKhongDau:"Khong-Dau")
								<a href="{{ route('tintuc',[$tt->id, $tkd]) }}">
									<h4>
									<span class="glyphicon glyphicon-list-alt"></span>
									{{ isset($tt['TieuDe'])?$tt['TieuDe']: "Chưa có tiêu đề" }}
									</h4>
								</a>
								@endforeach
								
							</div>
							@endif
							<div class="break"></div>
		                </div>
						@endif
						@endforeach
		                <!-- end item -->

					</div>
	            </div>
        	</div>
        </div>
        <!-- /.row -->
</div>
@endsection