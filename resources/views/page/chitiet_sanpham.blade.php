@extends("Layouts.master")
@section("content")
<div class="inner-header">
		<div class="container">
			<div class="pull-left">
				<h6 class="inner-title">Sản phẩm {{$sanpham->name}}</h6>
			</div>
			<div class="pull-right">
				<div class="beta-breadcrumb font-large">
					<a href="{{route('index')}}">Trang Chủ</a> / <span>{{$sanpham->name}}</span>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
</div>

<div class="container">
		<div id="content">
			<div class="row">
				<div class="col-sm-9">

					<div class="row">
						<div class="col-sm-4">
							<img src="image/product/{{$sanpham->image}}" alt="hình sản phẩm">
						</div>
						<div class="col-sm-8">
							<div class="single-item-body">
								<p class="single-item-title">{{$sanpham->name}}</p>
								<p class="single-item-price" style="font-size:18px">
									@if($sanpham->promotion_price==0)
                                        <span class="flash_sale">{{number_format($sanpham->unit_price)}} đồng</span>
                                    @else
                                        <span class="flash_del">{{number_format($sanpham->unit_price)}} đồng</span>
                                        <span class="flash_sale">{{number_format($sanpham->promotion_price)}} đồng</span>
                                    @endif
								</p>
							</div>

							<div class="clearfix"></div>
							<div class="space20">&nbsp;</div>

							<div class="single-item-desc">
								<p>{{$sanpham->description}}<p>
							</div>
							<div class="space20">&nbsp;</div>

							<p>Đơn Vị Tính</p>
							<div class="single-item-options">
								<select class="wc-select" name="size">
									<option>Chọn ĐVT</option>
									<option value="hộp" {{$sanpham->unit=="hộp"?"selected":""}}>hộp</option>
									<option value="cái" {{$sanpham->unit=="cái"?"selected":""}}>cái</option>
								</select>
								<a class="add-to-cart" href="{{route('themgiohang', $sanpham->id)}}"><i class="fa fa-shopping-cart"></i></a>
								<div class="clearfix"></div>
							</div>
						</div>
					</div>

					<div class="space40">&nbsp;</div>
					<div class="woocommerce-tabs">
						<ul class="tabs">
							<li><a href="#tab-description">Description</a></li>
							<li><a href="#tab-reviews">Reviews (0)</a></li>
						</ul>

						<div class="panel" id="tab-description">
							<p>{{$sanpham->description}}</p>
						</div>
						<div class="panel" id="tab-reviews">
							<p>No Reviews</p>
						</div>
					</div>
					<div class="space50">&nbsp;</div>
					<div class="beta-products-list">
						<h4>Sản phẩm cùng loại</h4>

						<div class="row">
                            @foreach($sanpham_lienquan as $splq)
							<div class="col-sm-4">
								<div class="single-item">
                                    @if($splq->promotion_price!=0)
                                    <div calss="ribbon-wrapper"><div calss="ribbon salesale">Sale</div></div>
                                    @endif
									<div class="single-item-header">
										<a href="{{route('chitietsanpham', $splq->id)}}"><img src="image/product/{{$splq->image}}" alt="hình sản phẩm" height="250"></a>
									</div>
									<div class="single-item-body">
										<p class="single-item-title">{{$splq->name}}</p>
										<p class="single-item-price">
                                        @if($splq->promotion_price==0)
                                            <span class="flash_sale">{{number_format($splq->unit_price)}} đồng</span>
                                        @else
                                            <span class="flash_del">{{number_format($splq->unit_price)}} đồng</span>
                                            <span class="flash_sale">{{number_format($splq->promotion_price)}} đồng</span>
                                        @endif
										</p>
									</div>
									<div class="single-item-caption">
										<a class="add-to-cart pull-left" href="{{route('themgiohang', $splq->id)}}"><i class="fa fa-shopping-cart"></i></a>
										<a class="beta-btn primary" href="{{route('chitietsanpham', $splq->id)}}">Chi tiết <i class="fa fa-chevron-right"></i></a>
										<div class="clearfix"></div>
									</div>
								</div>
							</div>
                            @endforeach
						</div>
                        <div class="row">{{$sanpham_lienquan->links()}}</div>
					</div> <!-- .beta-products-list -->
				</div>
				<div class="col-sm-3 aside">
					<div class="widget">
						<h3 class="widget-title">Sản phẩm bán chạy</h3>

						<div class="widget-body">
							<div class="beta-sales beta-lists">
                                @foreach($sanpham_banchay as $spbc)
								<div class="media beta-sales-item">
									<a class="pull-left" href="{{route('chitietsanpham', $spbc->id)}}"><img src="image/product/{{$spbc->image}}" alt="hình sản phẩm"></a>
									<div class="media-body">
										{{$spbc->name}}
										<span class="beta-sales-price">
                                            @if($spbc->promotion_price==0)
                                                <span class="flash_sale">{{number_format($spbc->unit_price)}} đồng</span>
                                            @else
                                                <span class="flash_del">{{number_format($spbc->unit_price)}} đồng</span>
                                                <span class="flash_sale">{{number_format($spbc->promotion_price)}} đồng</span>
                                            @endif
                                        </span>
									</div>
								</div>
                                @endforeach
							</div>
						</div>
					</div> <!-- best sellers widget -->
					<div class="widget">
						<h3 class="widget-title">Sản phẩm mới</h3>
						<div class="widget-body">
							<div class="beta-sales beta-lists">
                                @foreach($sanpham_moi as $spm)
								<div class="media beta-sales-item">
									<a class="pull-left" href="{{route('chitietsanpham', $spm->id)}}"><img src="image/product/{{$spm->image}}" alt="hình sản phẩm"></a>
									<div class="media-body">
										{{$spm->name}}<br/>
										<span class="beta-sales-price">
                                            @if($spm->promotion_price==0)
                                                <span class="flash_sale">{{number_format($spm->unit_price)}} đồng</span>
                                            @else
                                                <span class="flash_sale">{{number_format($spm->promotion_price)}} đồng</span>
                                            @endif
                                        </span>
									</div>
								</div>
                                @endforeach
							</div>
						</div>
					</div> <!-- best sellers widget -->
				</div>
			</div>
		</div> <!-- #content -->
</div> <!-- .container -->
@endsection