@extends('web.layout.main')
@section('title',trans("Liên hệ"))
@section('keyword','')
@section('description','')
@section('image', '')
@section('style')
	<style>
		form *{
			font-size: 13px;
		}
	</style>
@endsection
@section('content')
<article>
	<section>
		<div class="box-breadcrumb" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
			<div class="container">
				<div class="block-title">
					<h3>{!! trans("Liên hệ") !!}</h3>
					<ol class="breadcrumb">
						<li><a href="/">{!! trans("Trang chủ") !!}</a></li>
						<li><a>{!! trans("Liên hệ") !!}</a></li>
					</ol>
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-warpper-contact">
			<div class="container">
				<div class="row">
					@if(!empty($data['data_contact_info']))
					@foreach($data['data_contact_info'] as $item)
					<div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
						<div class="contact-item">
							<div class="block-images">
								<a href="#"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
							</div>
							<div class="block-content">
								{!!$item['content']!!}
							</div>
						</div>
					</div>
					@endforeach
					@endif
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-mapper">
			<div class="container">
				<div class="row row-mapper">
					<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-mapper">
						<div class="block-images"><img src="/style/web/images/bg-contact.jpg?v=1" alt="" class="img-fluid"></div>
					</div>
					<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-mapper">
						<div class="block-content">
							<h3>{!! trans("LIÊN HỆ") !!}</h3>
							<form action="{{route('web.submit_contact')}}" method="GET">
			     				@include('web.page.general.alert-status')
			     				<div class="form-group">
							      	<input type="text" class="form-control"placeholder="{!! trans("Họ tên") !!}" name="fullname">
							    </div>
							    <div class="form-group">
							      	<input type="text" class="form-control" placeholder="{!! trans("Email") !!}" name="email">
							    </div>
							    <div class="form-group">
							      	<input type="text" class="form-control" placeholder="{!! trans("Điện thoại") !!}" name="phone">
							    </div>
							    <div class="form-group">
							      	<textarea type="text" class="form-control" placeholder="{!! trans("Nhập nội dung") !!}" name="content" rows="4"></textarea>
							    </div>
							    <div class="form-group">
							    	<button type="submit" class="btn btn-danger">{!! trans("Gửi") !!}</button>
							    </div>
						    </form>
						</div>
					</div>
				</div>
			</div>
			<br>
			{{-- <div class="block-map-content">
				<div class="embed-responsive embed-responsive-21by9">
					<iframe class="embed-responsive-item" src="..."></iframe>
				</div>
			</div> --}}
		</div>
	</section>
</article>
@endsection
