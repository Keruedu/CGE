@extends('web.layout.main')
@section('title',trans("Môi trường học tập"))
@section('keywords',$data['meta']->meta_keywords ?? '')
@section('description', $data['meta']->meta_description ?? '')
@section('image', '')
@section('style')

@endsection
@section('content')
<article>
	<section>
		<div class="box-breadcrumb">
			<div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-contact.png);">
				<div class="container">
					<h2>{!! trans("Môi Trường Học Tập") !!}</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">{!! trans("Trang chủ") !!}</a></li>
					<li class="active">{!! trans("Môi Trường Học Tập") !!}</li>
				</ol>
			</div>
		</div>
	</section>
	<section class="bg-environment-parterm">
		<section>
			<div class="box-environment-pages">
				<div class="container">
					<div class="block-header-title">
						<h2>{!! trans("International Chinese Language Environment") !!}</h2>
						<ul>
							<li>{!! trans("Cơ sở vật chất hiện đại") !!}</li>
							<li>{!! trans("Thiết kế lớp học phù hợp cho bé nhỏ tỉ mỉ đến từng chi tiết") !!}</li>
							<li>{!! trans("100% sử dụng tiếng Trung") !!}</li>
						</ul>
						<div class="text-center mb-3">
							<a href="#" class="btn btn-readmore">{!! trans("Xem thêm") !!}</a>
						</div>
						<div class="block-content">

						</div>
					</div>
					@if(!empty($data['list_images_folder']))
					<div class="row rows-environment-pages edit-style-slick dark">
	                    @foreach($data['list_images_folder'] as $item)
	                        <div><a class="environment-pages-item" href="{{asset($item)}}" data-fancybox="images"><img src="{{asset($item)}}" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
	                    @endforeach
					</div>
					@endif
				</div>
			</div>
		</section>
		<section>
			@if(!empty($data['data_video_clip']))
			<div class="box-video-pages">
				<div class="container">
					<div class="row rows-video-pages edit-style-slick dark">
						@foreach($data['data_video_clip'] as $key => $item)
						<div>
							<div class="video-item">
								<div class="block-images">
									<a href="#"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
									<a class="play" data-fancybox href="{{$item['content']}}"></a>
								</div>
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
			@endif
		</section>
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
        $(document).ready(function(){
            $(".moi_truong_hoc_tap").addClass("active");
        })
    </script>
@endsection
