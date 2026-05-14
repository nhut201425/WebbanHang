@extends("layouts/master")
@section("content")
<div class="inner-header">
<div class="container">
<div class="pull-left">
<h6 class="inner-title">Thư góp Ý Kiến</h6>
</div>
<div class="pull-right">
<div class="beta-breadcrumb font-large">
<a href="{{route('index')}}">Trang Chủ</a> / <span>Liên Hệ</span>
</div>
</div>
<div class="clearfix"></div>
</div>
</div>
<div class="beta-map">
<div class="abs-fullwidth beta-map wow flipInX"><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d125416.68938543226!2d106.692608!3d10.7905024!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1726314419607!5m2!1sen!2s" ></iframe></div>
</div>
<div class="container">
<div id="content" class="space-top-none">
<div class="space50">&nbsp;</div>
<div class="row">
<div class="col-sm-8">
<h2>Nhập Nội Dung Góp Ý</h2>
<div class="space20">&nbsp;</div>
<p>Để đi đến chi tiết nhỏ nhất, không ai nên thực hiện bất kỳ loại
công việc nào trừ khi anh ta thu được lợi ích nào đó từ nó. Đừng tức giận với nỗi
đau trong sự quở trách trong niềm vui mà anh ấy muốn được thoát khỏi nỗi đau với hy
vọng rằng không có sự sinh sản. Trừ khi họ bị dục vọng làm cho mù quáng, nếu không
họ sẽ không bước ra, họ có lỗi nếu bỏ rơi bổn phận và mềm lòng, đó là lao nhọc.</p>

<div class="space20">&nbsp;</div>
<form action="#" method="post" class="contact-form">
<div class="form-block">
<input name="name" type="text" value="{{Auth::user()->name}}">

</div>
<div class="form-block">
<input name="your-email" type="email" value="{{Auth::user()->email}}">
</div>
<div class="form-block">
<input name="subject" type="text" placeholder="Vui lòng nhập chủ đề">

</div>
<div class="form-block">
<textarea name="message" placeholder="Vui lòng nhập nội dung góp ý"></textarea>
</div>
<div class="form-block">
<button type="submit" class="beta-btn primary">Send Message

<i class="fa fa-chevron-right"></i></button>

</div>
</form>
</div>
<div class="col-sm-4">
<h2>Contact Information</h2>
<div class="space20">&nbsp;</div>
<h6 class="contact-title">Address</h6>
<p>Suite 127 / 267 – 277 Brussel St,<br>62 Croydon, NYC <br>Newyork</p>
<div class="space20">&nbsp;</div>
<h6 class="contact-title">Yêu cầu kinh doanh</h6>
<p>Doloremque laudantium, totam rem aperiam, <br>inventore veritatio beatae. <br>
<a href="mailto:biz@betadesign.com">biz@betadesign.com</a>
</p>
<div class="space20">&nbsp;</div>
<h6 class="contact-title">Employment</h6>
<p>We’re always looking for talented persons to <br>join our team. <br>
<a href="hr@betadesign.com">hr@betadesign.com</a>
</p>
</div>
</div>
</div> <!-- #content -->
</div> <!-- .container -->
@endsection