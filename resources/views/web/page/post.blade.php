@extends('web.layout.main')
@section('title',$data['detail_cat_post']['title'])
@section('keywords',$data['detail_cat_post']['keyword'])
@section('description',$data['detail_cat_post']['meta_description'])
@section('image','')
@section('content')
<article>
	<section>
		<div class="box-breadcrumb">
			<div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-blog.png);">
				<div class="container">
					<h2>{!! $data['detail_cat_post']['title'] !!}</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">{!! trans("Trang chủ") !!}</a></li>
					<li class="active">{!! $data['detail_cat_post']['title'] !!}</li>
				</ol>
			</div>
		</div>
	</section>
	<section>
		<div class="container">
			<div class="row">
				<a class="col-md-4 col-12" href="{{route("web.post_all",["slug_cat_post"=>"kien-thuc"])}}">
					<div class="content text-center" >
						<img class="img-rounded w-50" src="{{asset("style/web/images/blog/post_2.png")}}">
						<h2>{!! trans('KIẾN THỨC') !!}</h2>
					</div>
				</a>
				<a class="col-md-4 col-12" href="{{route("web.post_all",["slug_cat_post"=>"su-kien"])}}">
					<div class="content text-center" >
						<img class="img-rounded w-50" src="{{asset("style/web/images/blog/post_1.png")}}">
						<h2>{!! trans('SỰ KIỆN') !!}</h2>
					</div>
				</a>
				<a class="col-md-4 col-12" href="{{route("web.post_all",["slug_cat_post"=>"tuyen-dung"])}}">
					<div class="content text-center" >
						<img class="img-rounded w-50" src="{{asset("style/web/images/blog/post_3.png")}}">
						<h2>{!! trans('TUYỂN DỤNG') !!}</h2>
					</div>
				</a>
			</div>
		</div>
	</section>
	<section>
		@if(!empty($data['data_post']))
			<div class="box-blog">
				<div class="container">
					<div class="block-header-title">
						<h2>{!! $data['detail_cat_post']['title'] !!}</h2>
					</div>
					<div class="row">
						@foreach($data['data_post'] as $blog)
							<div class="col-md-4 col-12">
								<div class="card">
									<a href="{{ $blog['url'] }} ">
										<img class="card-img-top" src="{{ $blog['photo'] }}" alt="Card image">
									</a>
									<div class="card-body">
										<small>{{ $blog['date'] }}</small>
										<a href="{{ $blog['url'] }} ">
											<h4 class="card-title">{{ $blog['title'] }}</h4>
										</a>
										<a href="{{ $blog['url'] }} ">
											<p class="card-text">{{ trans('Xem thêm') }} <i class="fa fa-arrow-right"></i></p>
										</a>

									</div>
								</div>
							</div>
						@endforeach
					</div>
					{!! $data['list_post']->appends(request()->query())->links('web.page.general.pagination') !!}
				</div>
			</div>
		@endif
	</section>

{{--	<section>--}}
{{--		@if(!empty($data['data_post']))--}}
{{--			<div class="box-blog">--}}
{{--				<div class="container">--}}
{{--					<div class="block-header-title">--}}
{{--						<h2>{!! trans("CHIA SẺ KIẾN THỨC (YOUTUBE)") !!}</h2>--}}
{{--					</div>--}}
{{--					<div class="row">--}}
{{--						<div class="row">--}}
{{--							@foreach($data['list_video_clip'] as $blog)--}}
{{--								<div class="col-md-4 col-12">--}}
{{--									<div class="card">--}}
{{--										<a class="play" data-fancybox href="{{$blog['content']}}">--}}
{{--											<img class="card-img-top" src="{{ $blog['photo'] }}" alt="Card image">--}}
{{--										</a>--}}
{{--										<div class="card-body">--}}
{{--											<small>{{ $blog['date'] }}</small>--}}
{{--											<a class="play" data-fancybox href="{{$blog['content']}}">--}}
{{--												<h4 class="card-title">{{ $blog['title'] }}</h4>--}}
{{--											</a>--}}
{{--											<a class="play" data-fancybox href="{{$blog['content']}}">--}}
{{--												<p class="card-text">{{ trans('Xem thêm') }} <i class="fa fa-arrow-right"></i></p>--}}
{{--											</a>--}}

{{--										</div>--}}
{{--									</div>--}}
{{--								</div>--}}
{{--							@endforeach--}}
{{--						</div>--}}
{{--					</div>--}}

{{--				</div>--}}
{{--			</div>--}}
{{--		@endif--}}
{{--	</section>--}}
{{--	<section style="display: none">--}}
{{--		<div class="box-rows-posts">--}}
{{--			<div class="container">--}}
{{--				@if(isset($data['data_post']))--}}
{{--				<div class="row">--}}
{{--					@foreach($data['data_post'] as $item)--}}
{{--					<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">--}}
{{--						<div class="post-item">--}}
{{--							<div class="block-images">--}}
{{--								<a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>--}}
{{--							</div>--}}
{{--							<div class="block-content">--}}
{{--								<div class="block-label">--}}
{{--									<label>{{$data['detail_cat_post']['title']}}</label>--}}
{{--									<span>{{$item['date']}}</span>--}}
{{--								</div>--}}
{{--								<h3><a href="{{$item['url']}}">{{$item['title']}}</a></h3>--}}
{{--								<p>{{$item['description']}}</p>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--					</div>--}}
{{--					@endforeach--}}
{{--				</div>--}}
{{--				{!! $data['list_post']->appends(request()->query())->links('web.page.general.pagination') !!}--}}
{{--				@endif--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</section>--}}
	<section>
		<div class="box-newsletter">
			<div class="container">
				<div class="block-header-title">
					<h2>{!! trans("Đăng Ký Tư Vấn Miễn Phí") !!}</h2>
					<p>{!! trans("Quý phụ huynh/học viên quan tâm đến chương trình vui lòng điền vào bảng thông tin dưới đây để được tư vấn miễn phí.") !!}</p>
				</div>
				<form id="form_submit_contact">
					<div class="row">
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
							<input type="text" class="form-control" placeholder="{!! trans("Họ và tên học viên") !!}" value="" name="fullname">
							<input type="text" class="form-control" placeholder="{!! trans("Điện thoại liên hệ") !!}" value="" name="phone">

						</div>
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
							<input type="email" class="form-control" placeholder="{!! trans("Email liên hệ") !!}" value=""  name="email">
							<select class="form-control" name="course">
								<option value="">Vui lòng chọn</option>
								@foreach($data['courses'] as $course)
									<option value=">{{$course->name}}">{{$course->name}}</option>
								@endforeach
							</select>
						</div>
						<div class="col-md-12">
							<textarea name="content" id="content" class="form-control"  rows="8" placeholder="{!! trans("Ghi chú thêm nhu cầu khoá học") !!}"></textarea>
						</div>
					</div>
					<div class="block-submit">
						<button type="submit" class="btn btn-readmore">{!! trans("Đăng Ký") !!}</button>
					</div>
				</form>
			</div>
		</div>
	</section>
	<section>
		<div class="box-mapper mb-0">
			<div class="embed-responsive embed-responsive-edit-21by9">
				<iframe class="embed-responsive-item" src="{!!isset($config_key['ban-do']['value']) ? $config_key['ban-do']['value'] : null!!}" allowfullscreen="" loading="lazy"></iframe>
			</div>
		</div>
	</section>
	<section>
		<div class="box-info-address-footer">
			<div class="container">
				<ul class="row justify-content-center justify-content-sm-between">
					<li><img src="/style/web/images/icon_location.png" alt="" class="img-fluid">{!!isset($config_key['dia-chi']['value']) ? $config_key['dia-chi']['value'] : null!!}</li>
					<li><img src="/style/web/images/icon_phone.png" alt="" class="img-fluid">{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}</li>
					<li><img src="/style/web/images/icon_mail.png" alt="" class="img-fluid">{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}</li>
				</ul>
			</div>
		</div>
	</section>
</article>
@endsection
@section('script')
    <script>
    	$(".pagination").addClass("justify-content-center");
        $(document).ready(function(){
            $(".post_all").addClass("active");
			$("#form_submit_contact").submit(function(event){
				if($('[name=fullname]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Họ tên") !!}");
					return false;
				}
				if($('[name=email]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Email") !!}");
					return false;
				}
				if($('[name=phone]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Điện Thoại") !!}");
					return false;
				}
				if($('[name=course]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Khoá học") !!}");
					return false;
				}
				if($('[name=content]').val() == ""){
					alert("{!! trans("Bạn chưa nhập Khoá học") !!}");
					return false;
				}
				$.ajax({
					url:'{{route("contact.create")}}',
					type:'GET',
					data:$(this).serialize(),
					success:function(result){
						alert("{!! trans("Gửi liên hệ thành công!") !!}");
					}
				});
				return false;
			})
        })
    </script>
@endsection
