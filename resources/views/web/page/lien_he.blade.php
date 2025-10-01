@extends('web.layout.main')
@section('title',trans("Liên hệ"))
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
                    <h2>{!! trans("Liên Hệ") !!}</h2>
                </div>
            </div>
            <div class="container">
                <ol class="breadcrumb">
                    <li><a href="#">{!! trans("Trang chủ") !!}</a></li>
                    <li class="active">{!! trans("Liên hệ") !!}</li>
                </ol>
            </div>
        </div>
    </section>
    <section>
        <div class="box-contact-home">
            <div class="container">
                @include('web.page.general.alert-status')
                <div class="block-header-title">
                    <h2>{!! trans("Liên Hệ") !!}</h2>
                    <p>We Are Here To Help - Connect With Us</p>
                </div>
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="block-images">
                            <img src="/style/web/images/bg-contact.png?v=1" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="block-content">
                            <ul>
                                 <li class="contact-social">
                                     <a href="https://www.tiktok.com/@cge_hoanguquocte/" target="_blank"><i class="fab fa-tiktok">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14px" height="15px" viewBox="0 0 448 512">
                                        <path stroke="#fff" stroke-width="3" fill="currentColor" d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/>
                                    </svg></i></a>
                                    <a href="https://www.facebook.com/CGEHOANGUQUOCTE?mibextid=b06tZ0" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.instagram.com/cge_hoanguquocte/" target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://www.youtube.com/@cge_hoanguquocte/" target="_blank"><i class="fab fa-youtube"></i></a>
                                </li>
                                <li class="contact-phone"><a href="tel:{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}">{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}</a></li>
                                <li class="contact-email"><a href="mailto:{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}">{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}</a></li>
                                <li class="contact-address">{!!isset($config_key['dia-chi']['value']) ? trans($config_key['dia-chi']['value']) : null!!}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="dang-ky-tu-van">
        <div class="box-contact-form">
            <div class="container">
                <div class="block-header-title">
                    <h2>{!! trans("Đăng Ký Tư Vấn Miễn Phí--2--") !!}</h2>
                    <p>{!! trans("Quý phụ huynh/học viên quan tâm đến chương trình vui lòng điền vào bảng thông tin dưới đây để được tư vấn miễn phí.--2--") !!}</p>
                </div>
                <form id="form_submit_contact">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_name">{!! trans("Họ và tên học viên") !!} *:</label>
                                <input type="text" class="form-control" id="contact_name" placeholder=""  name="fullname">
                            </div>
                            <div class="form-group">
                                <label for="contact_phone">{!! trans("Điện thoại liên hệ") !!} *:</label>
                                <input type="number" class="form-control" placeholder="" value="" id="contact_phone" name="phone">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_email">{!! trans("Email liên hệ") !!} *:</label>
                                <input type="email" class="form-control" placeholder="" value=""  id="contact_email" name="email">
                            </div>
                            <div class="form-group">
                                <label for="contact_course">{!! trans("Khoá học") !!} *:</label>
                                <select class="form-control" id="contact_course" name="course">
                                    <option value="">{!! trans("Vui lòng chọn") !!}</option>
                                    @foreach($data['courses'] as $course)
                                        <option value=">{{$course->name}}">{{$course->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="contact_message">{!! trans("Nội dung cần tư vấn (nếu có)") !!} :</label>
                                <textarea name="content" class="form-control" rows="4" cols="20"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center mt-5">
                        <button type="submit" class="btn btn-warning">{!! trans("Đăng Ký") !!}</button>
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
                    <li><img src="/style/web/images/icon_location.png" alt="" class="img-fluid">{!!isset($config_key['dia-chi']['value']) ? trans($config_key['dia-chi']['value']) : null!!}</li>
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
            $(".tu_van_khoa_hoc").addClass("active");
        })
    </script>
    <script>
        $(document).ready(function(){
			$("#form_submit_contact").submit(function(event){
				if($('[name=fullname]').val().trim() == ""){
					alert("{!! trans("Bạn chưa nhập Họ tên") !!}");
					return false;
				}
				if($('[name=email]').val().trim() == ""){
					alert("{!! trans("Bạn chưa nhập Email") !!}");
					return false;
				}
				if($('[name=phone]').val().trim() == ""){
					alert("{!! trans("Bạn chưa nhập Điện Thoại") !!}");
					return false;
				}
				if($('[name=course]').val().trim() == ""){
					alert("{!! trans("Bạn chưa nhập Khoá học") !!}");
					return false;
				}
				if($('[name=content]').val().trim() == ""){
					alert("{!! trans("Bạn chưa nhập Khoá học") !!}");
					return false;
				}
				$.ajax({
					url:'{{route('web.submit_contact')}}',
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
