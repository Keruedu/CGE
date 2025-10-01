@extends('web.layout.main')
@section('title',$data['detail_cat_post']['title'])
@section('keyword',$data['detail_cat_post']['keyword'])
@section('description',$data['detail_cat_post']['meta_description'])
@section('image','')
@section('content')
<article>
	<section>
		<div class="box-breadcrumb">
			<div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-blog.png);">
				<div class="container">
					<h2>Blog</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">Trang chủ</a></li>
					<li class="active">Blog</li>
				</ol>
			</div>
		</div>
	</section>
	<section>
		<div class="box-rows-posts">
			<div class="container">
				@if(isset($data['data_post']))
				<div class="row">
					@foreach($data['data_post'] as $item)
					<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
						<div class="post-item">
							<div class="block-images">
								<a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
							</div>
							<div class="block-content">
								<div class="block-label">
									<label>{{$data['detail_cat_post']['title']}}</label>
									<span>{{$item['date']}}</span>
								</div>
								<h3><a href="{{$item['url']}}">{{$item['title']}}</a></h3>
								<p>{{$item['description']}}</p>
							</div>
						</div>
					</div>
					@endforeach
				</div>
				{!! $data['list_post']->appends(request()->query())->links('web.page.general.pagination') !!}
				@endif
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
        })
    </script>
@endsection