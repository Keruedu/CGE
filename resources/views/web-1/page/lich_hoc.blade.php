@extends('web.layout.main')
@section('title','Lịch học')
@section('keyword','')
@section('description','')
@section('image', '')
@section('style')

@endsection
@section('content')
<article>
	<section>
		<div class="box-breadcrumb">
			<div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-contact.png);">
				<div class="container">
					<h2>Lịch Học</h2>
				</div>
			</div>
			<div class="container">
				<ol class="breadcrumb">
					<li><a href="#">Trang chủ</a></li>
					<li class="active">Lịch Học</li>
				</ol>
			</div>
		</div>
	</section>
	<section>
		<div class="box-class-experience">
			<div class="container">
				<h2>Lớp Học Trải Nghiệm</h2>
				<p>Ba mẹ muốn tìm hiểu lớp học ở CGE diễn ra thú vị như thế nào thì nhanh tay đăng ký con tham gia ngay nhé</p>
				<a href="{{route("web.lien_he")}}" class="btn btn-readmore">Đăng Kí Ngay</a>
			</div>
		</div>
		<div class="block-schedule-header-title">
			<h2>Learn Together To Grow Together</h2>
		</div>
		<div class="box-schedule">
			<div class="container">
				<div class="block-schedule-wrap">
					@if(isset($config_key['lịch-học']['value']))
					@php
						$string_lich_hoc = strip_tags(trim($config_key['lịch-học']['value']));
						$arr_lich_hoc = explode("|",$string_lich_hoc);
					@endphp
					<div class="th">
						<div>{!!isset($arr_lich_hoc[0]) && trim($arr_lich_hoc[0]) !== "x" ? trim($arr_lich_hoc[0]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[1]) && trim($arr_lich_hoc[1]) !== "x" ? trim($arr_lich_hoc[1]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[2]) && trim($arr_lich_hoc[2]) !== "x" ? trim($arr_lich_hoc[2]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[3]) && trim($arr_lich_hoc[3]) !== "x" ? trim($arr_lich_hoc[3]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[4]) && trim($arr_lich_hoc[4]) !== "x" ? trim($arr_lich_hoc[4]) : ""!!}</div>
					</div>
					<div class="tr">
						<div>{!!isset($arr_lich_hoc[5]) && strip_tags(trim($arr_lich_hoc[5])) !== "x" ? strip_tags(trim($arr_lich_hoc[5])) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[6]) && trim($arr_lich_hoc[6]) !== "x" ? trim($arr_lich_hoc[6]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[7]) && trim($arr_lich_hoc[7]) !== "x" ? trim($arr_lich_hoc[7]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[8]) && trim($arr_lich_hoc[8]) !== "x" ? trim($arr_lich_hoc[8]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[9]) && trim($arr_lich_hoc[9]) !== "x" ? trim($arr_lich_hoc[9]) : ""!!}</div>
					</div>
					<div class="tr">
						<div>{!!isset($arr_lich_hoc[10]) && strip_tags(trim($arr_lich_hoc[10])) !== "x" ? strip_tags(trim($arr_lich_hoc[10])) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[11]) && trim($arr_lich_hoc[11]) !== "x" ? trim($arr_lich_hoc[11]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[12]) && trim($arr_lich_hoc[12]) !== "x" ? trim($arr_lich_hoc[12]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[13]) && trim($arr_lich_hoc[13]) !== "x" ? trim($arr_lich_hoc[13]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[14]) && trim($arr_lich_hoc[14]) !== "x" ? trim($arr_lich_hoc[14]) : ""!!}</div>
					</div>
					<div class="tr">
						<div>{!!isset($arr_lich_hoc[15]) && strip_tags(trim($arr_lich_hoc[15])) !== "x" ? strip_tags(trim($arr_lich_hoc[15])) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[16]) && trim($arr_lich_hoc[16]) !== "x" ? trim($arr_lich_hoc[16]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[17]) && trim($arr_lich_hoc[17]) !== "x" ? trim($arr_lich_hoc[17]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[18]) && trim($arr_lich_hoc[18]) !== "x" ? trim($arr_lich_hoc[18]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[19]) && trim($arr_lich_hoc[19]) !== "x" ? trim($arr_lich_hoc[19]) : ""!!}</div>
					</div>
					<div class="tr">
						<div>{!!isset($arr_lich_hoc[20]) && strip_tags(trim($arr_lich_hoc[20])) !== "x" ? strip_tags(trim($arr_lich_hoc[20])) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[21]) && trim($arr_lich_hoc[21]) !== "x" ? trim($arr_lich_hoc[21]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[22]) && trim($arr_lich_hoc[22]) !== "x" ? trim($arr_lich_hoc[22]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[23]) && trim($arr_lich_hoc[23]) !== "x" ? trim($arr_lich_hoc[23]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[24]) && trim($arr_lich_hoc[24]) !== "x" ? trim($arr_lich_hoc[24]) : ""!!}</div>
					</div>
					<div class="tr">
						<div>{!!isset($arr_lich_hoc[25]) && strip_tags(trim($arr_lich_hoc[25])) !== "x" ? strip_tags(trim($arr_lich_hoc[25])) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[26]) && trim($arr_lich_hoc[26]) !== "x" ? trim($arr_lich_hoc[26]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[27]) && trim($arr_lich_hoc[27]) !== "x" ? trim($arr_lich_hoc[27]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[28]) && trim($arr_lich_hoc[28]) !== "x" ? trim($arr_lich_hoc[28]) : ""!!}</div>
						<div>{!!isset($arr_lich_hoc[29]) && trim($arr_lich_hoc[29]) !== "x" ? trim($arr_lich_hoc[29]) : ""!!}</div>
					</div>
					@endif
				</div>
			</div>
		</div>
	</section>
	<section>
		<div class="box-newsletter-pages">
			<div class="box-newsletter">
				<div class="container">
					<div class="block-header-title">
						<h2>Đăng Ký Tư Vấn Miễn Phí</h2>
						<p>Quý phụ huynh quan tâm đến chương trình vui lòng điền vào bảng thông tin hoặc nhấp vào đường link dưới đây để được tư vấn miễn phí. </p>
					</div>
					<form id="form_submit_contact">
	                    <div class="row">
	                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
	                            <input type="text" class="form-control" placeholder="Họ và tên" value="" name="fullname">
	                        </div>
	                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
	                            <input type="email" class="form-control" placeholder="Nhập email" value=""  name="email">
	                        </div>
	                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
	                            <input type="text" class="form-control" placeholder="Nhập số điện thoại" value="" name="phone">
	                        </div>
	                    </div>
	                    <div class="block-submit">
	                        <button type="submit" class="btn btn-readmore">Đăng Ký</button>
	                    </div>
	                </form>
				</div>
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
        $(document).ready(function(){
            $(".lich_hoc").addClass("active");
        })
    </script>
    <script>
        $(document).ready(function(){
           $("#form_submit_contact").submit(function(event){
                if($('[name=fullname]').val() == ""){
                    alert("Bạn chưa nhập Họ tên");
                    return false;
                }
                if($('[name=email]').val() == ""){
                    alert("Bạn chưa nhập Email");
                    return false;
                }
                if($('[name=phone]').val() == ""){
                    alert("Bạn chưa nhập Điện Thoại");
                    return false;
                }
                $.ajax({
                    url:'{{route("contact.create")}}',
                    type:'GET',
                    data:$(this).serialize(),
                    success:function(result){
                        alert("Gửi liên hệ thành công!");
                    }
                });
                return false;
            })
        })
    </script>
@endsection