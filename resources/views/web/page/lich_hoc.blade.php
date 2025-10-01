@extends('web.layout.main')
@section('title',trans("Lịch học"))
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
					<h2>{!! trans("Lịch Học") !!}</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">{!! trans("Trang chủ") !!}</a></li>
					<li class="active">{!! trans("Lịch Học") !!}</li>
				</ol>
			</div>
		</div>
	</section>
	<section>
		<div class="box-schedule">
			<div class="block-schedule-header-title">
				<h2><span class="text-linear">{!! trans("LỊCH HỌC") !!}</span></h2>
			</div>
			<div class="container">
				<div class="block-schedule-wrap table-responsive" style="border: none">
					@if(isset($config_key['lịch-học']['value']))
						@php
							$string_lich_hoc = strip_tags(trim($config_key['lịch-học']['value']),'<img>');
							$arr_lich_hoc = explode("|",$string_lich_hoc);
						@endphp
						<table class="table table-bordered">
							<thead>
							<tr class="row1">
								<th scope="col">{!!isset($arr_lich_hoc[0]) && trim($arr_lich_hoc[0]) !== "x" ? trans(trim($arr_lich_hoc[0])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[1]) && trim($arr_lich_hoc[1]) !== "x" ? trans(trim($arr_lich_hoc[1])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[2]) && trim($arr_lich_hoc[2]) !== "x" ? trans(trim($arr_lich_hoc[2])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[3]) && trim($arr_lich_hoc[3]) !== "x" ? trans(trim($arr_lich_hoc[3])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[4]) && trim($arr_lich_hoc[4]) !== "x" ? trans(trim($arr_lich_hoc[4])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[5]) && trim($arr_lich_hoc[5]) !== "x" ? trans(trim($arr_lich_hoc[5])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[6]) && trim($arr_lich_hoc[6]) !== "x" ? trans(trim($arr_lich_hoc[6])) : ""!!}</th>
								<th scope="col">{!!isset($arr_lich_hoc[7]) && trim($arr_lich_hoc[7]) !== "x" ? trans(trim($arr_lich_hoc[7])) : ""!!}</th>

							</tr>
							</thead>
							<tbody>
							<tr class="row2">
								<th scope="row">{!!isset($arr_lich_hoc[8]) && strip_tags(trim($arr_lich_hoc[8])) !==  "x" ? trans(strip_tags(trim($arr_lich_hoc[8]))) : ""!!}</th>
								<td>{!!isset($arr_lich_hoc[9]) && trim($arr_lich_hoc[9]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[9])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[10]) && trim($arr_lich_hoc[10]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[10])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[11]) && trim($arr_lich_hoc[11]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[11])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[12]) && trim($arr_lich_hoc[12]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[12])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[13]) && trim($arr_lich_hoc[13]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[13])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[14]) && trim($arr_lich_hoc[14]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[14])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[15]) && trim($arr_lich_hoc[15]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[15])) : ""!!}</td>
							</tr>
							<tr class="row3">
								<th scope="row">{!!isset($arr_lich_hoc[16]) && strip_tags(trim($arr_lich_hoc[16])) !==  "x" ? trans(strip_tags(trim($arr_lich_hoc[16]))) : ""!!}</th>
								<td>{!!isset($arr_lich_hoc[17]) && trim($arr_lich_hoc[17]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[17])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[18]) && trim($arr_lich_hoc[18]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[18])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[19]) && trim($arr_lich_hoc[19]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[19])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[20]) && trim($arr_lich_hoc[20]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[20])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[21]) && trim($arr_lich_hoc[21]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[21])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[22]) && trim($arr_lich_hoc[22]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[22])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[23]) && trim($arr_lich_hoc[23]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[23])) : ""!!}</td>
							</tr>
							<tr class="row4">
								<th scope="row">{!!isset($arr_lich_hoc[24]) && strip_tags(trim($arr_lich_hoc[24])) !==  "x" ? trans(strip_tags(trim($arr_lich_hoc[24]))) : ""!!}</th>
								<td>{!!isset($arr_lich_hoc[25]) && trim($arr_lich_hoc[25]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[25])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[26]) && trim($arr_lich_hoc[26]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[26])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[27]) && trim($arr_lich_hoc[27]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[27])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[28]) && trim($arr_lich_hoc[28]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[28])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[29]) && trim($arr_lich_hoc[29]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[29])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[30]) && trim($arr_lich_hoc[30]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[30])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[31]) && trim($arr_lich_hoc[31]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[31])) : ""!!}</td>
							</tr>
							<tr class="row5">
								<th scope="row">{!!isset($arr_lich_hoc[32]) && strip_tags(trim($arr_lich_hoc[32])) !==  "x" ? trans(strip_tags(trim($arr_lich_hoc[32]))) : ""!!}</th>
								<td>{!!isset($arr_lich_hoc[33]) && trim($arr_lich_hoc[33]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[33])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[34]) && trim($arr_lich_hoc[34]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[34])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[35]) && trim($arr_lich_hoc[35]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[35])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[36]) && trim($arr_lich_hoc[36]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[36])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[37]) && trim($arr_lich_hoc[37]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[37])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[38]) && trim($arr_lich_hoc[38]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[38])) : ""!!}</td>
								<td>{!!isset($arr_lich_hoc[39]) && trim($arr_lich_hoc[39]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[39])) : ""!!}</td>
							</tr>
							<tr class="row7">
								<th scope="row">{!! isset($arr_lich_hoc[40]) && strip_tags(trim($arr_lich_hoc[40])) !==  "x" ? trans(strip_tags(trim($arr_lich_hoc[40]))) : "" !!}</th>
								<td>{!! isset($arr_lich_hoc[41]) && trim($arr_lich_hoc[41]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[41])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[42]) && trim($arr_lich_hoc[42]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[42])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[43]) && trim($arr_lich_hoc[43]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[43])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[44]) && trim($arr_lich_hoc[44]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[44])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[45]) && trim($arr_lich_hoc[45]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[45])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[46]) && trim($arr_lich_hoc[46]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[46])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[47]) && trim($arr_lich_hoc[47]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[47])) : "" !!}</td>
							</tr>
							<tr class="row8">
								<th scope="row">{!! isset($arr_lich_hoc[48]) && strip_tags(trim($arr_lich_hoc[48])) !==  "x" ? trans(strip_tags(trim($arr_lich_hoc[48]))) : "" !!}</th>
								<td>{!! isset($arr_lich_hoc[49]) && trim($arr_lich_hoc[49]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[49])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[50]) && trim($arr_lich_hoc[50]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[50])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[51]) && trim($arr_lich_hoc[51]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[51])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[52]) && trim($arr_lich_hoc[52]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[52])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[53]) && trim($arr_lich_hoc[53]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[53])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[54]) && trim($arr_lich_hoc[54]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[54])) : "" !!}</td>
								<td>{!! isset($arr_lich_hoc[55]) && trim($arr_lich_hoc[55]) !==  "x" ? html_entity_decode(trim($arr_lich_hoc[55])) : "" !!}</td>
							</tr>
							</tbody>
						</table>
					@endif

				</div>
				<div class="container-note mt-4">
					<div class="row desktop-course">
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/K.png')}}">
								<div class="name">
									{!! trans('KINDY GENIUS') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/J.png')}}">
								<div class="name">
									{!! trans('JUNIOR GENIUS') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/H.png')}}">
								<div class="name">
									{!! trans('HSK') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/T.png')}}">
								<div class="name">
									{!! trans('TOCFL') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/B.png')}}">
								<div class="name">
									{!! trans('BUSINESS CHINESE') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/D.png')}}">
								<div class="name">
									{!! trans('DAILY CHINESE') !!}
								</div>
							</div>
						</div>
					</div>
					<div class="row mobile-course">
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/H.png')}}">
								<div class="name">
									{!! trans('HSK') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/T.png')}}">
								<div class="name">
									{!! trans('TOCFL') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/K.png')}}">
								<div class="name">
									{!! trans('KINDY GENIUS') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/J.png')}}">
								<div class="name">
									{!! trans('JUNIOR GENIUS') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/D.png')}}">
								<div class="name">
									{!! trans('DAILY CHINESE') !!}
								</div>
							</div>
						</div>
						<div class="col-xl-2 col-md-4 col-xs-6">
							<div class="note">
								<img src="{{asset('style/web/images/lich_hoc/B.png')}}">
								<div class="name">
									{!! trans('BUSINESS CHINESE') !!}
								</div>
							</div>
						</div>
						
					</div>
				</div>
			</div>

		</div>

	</section>
	<section>
		@if(!empty($data['blog_list']))
			<div class="box-blog">
				<div class="container">
					<div class="block-header-title">
						<h2>{!! trans('LỊCH KHAI GIẢNG') !!}</h2>
					</div>
					<div class="row">
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-8">
							<div class="card">
								<a href="{{ $data['blog_list'][0]['url'] }} ">
									<img class="card-img-top" src="{{ $data['blog_list'][0]['photo'] }}" alt="Card image">
								</a>
								<div class="card-body">
									<a href="{{ $data['blog_list'][0]['url'] }} ">
										<h4 class="card-title">{{ $data['blog_list'][0]['title'] }}</h4>
									</a>
									<small>{{ $data['blog_list'][0]['date'] }}</small>
									<p class="card-text">{{ $data['blog_list'][0]['description'] }}</p>
								</div>
							</div>
						</div>
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
							@foreach(Arr::except($data['blog_list'], [0]) as $blog)
								<div class="well blog">
									<a href="#">
										<div class="row">
											<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
												<div class="image">
													<img src="{{ $blog['photo'] }}" alt="">
												</div>
											</div>
											<div class="col-xs-12 col-sm-8 col-md-8 col-lg-8">
												<div class="blog-details">
													<div>{{ $blog['title'] }}</div>
													<small>{{ $data['blog_list'][0]['date'] }}</small>
												</div>
											</div>
										</div>
									</a>
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</div>
		@endif
	</section>
	<section>
		<div class="box-class-experience">
			<div class="container">
				<h2>{!! trans("Lớp Học Trải Nghiệm") !!}</h2>
				<p>{!! trans("Quý phụ huynh/học viên quan tâm đến chương trình vui lòng điền vào bảng thông tin dưới đây để được tư vấn miễn phí.") !!}</p>
				<form id="form_submit_contact">
					<div class="row">
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-4">
							<input type="text" class="form-control mb-4" placeholder="{!! trans("Họ và tên học viên") !!}" value="" name="fullname">
							<input type="text" class="form-control" placeholder="{!! trans("Điện thoại liên hệ") !!}" value="" name="phone">

						</div>
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-4">
							<input type="email" class="form-control mb-4" placeholder="{!! trans("Email liên hệ") !!}" value=""  name="email">
							<select class="form-control" name="course">
								<option value="">{!! trans("Vui lòng chọn") !!}</option>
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
						<button type="submit" class="btn btn-readmore">{!! trans("Đăng Kí Ngay") !!}</button>
					</div>
				</form>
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
        $(document).ready(function(){
            $(".lich_hoc").addClass("active");
        })
    </script>
    <script>
        $(document).ready(function(){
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
