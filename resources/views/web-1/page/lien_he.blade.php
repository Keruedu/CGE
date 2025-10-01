@extends('web.layout.main')
@section('title','Liên hệ')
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
                    <h2>Liên Hệ</h2>
                </div>
            </div>
            <div class="container">
                <ol class="breadcrumb">
                    <li><a href="#">Trang chủ</a></li>
                    <li class="active">Liên hệ</li>
                </ol>
            </div>
        </div>
    </section>
    <section>
        <div class="box-contact-home">
            <div class="container">
                @include('web.page.general.alert-status')
                <div class="block-header-title">
                    <h2>Liên Hệ</h2>
                    <p>We Are Here To Help - Connect With Us</p>
                </div>
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="block-images">
                            <img src="/style/web/images/bg-contact.png" alt="" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="block-content">
                            <ul>
                                <li class="contact-social">
                                    <a href="#"><img src="/style/web/images/contact/c53_8.png" alt="" class="img-fluid"></a>
                                    <a href="#"><img src="/style/web/images/contact/c54_8.png" alt="" class="img-fluid"></a>
                                    <a href="#"><img src="/style/web/images/contact/c55_8.png" alt="" class="img-fluid"></a>
                                    <a href="#"><img src="/style/web/images/contact/c56_8.png" alt="" class="img-fluid"></a>
                                </li>
                                <li class="contact-phone"><a href="tel:{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}">{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}</a></li>
                                <li class="contact-email"><a href="mailto:{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}">{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}</a></li>
                                <li class="contact-address">{!!isset($config_key['dia-chi']['value']) ? $config_key['dia-chi']['value'] : null!!}</li>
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
                    <h2>Đăng Ký Tư Vấn Miễn Phí</h2>
                    <p>Quý phụ huynh quan tâm đến chương trình vui lòng điền vào bảng thông tin hoặc nhấp vào đường link dưới đây để được tư vấn miễn phí. </p>
                </div>
                <form action="{{route('web.submit_contact')}}" method="GET">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_name">Họ và tên bé *:</label>
                                <input type="text" class="form-control" id="contact_name" placeholder="" required="" name="fullname">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_date">Năm sinh *:</label>
                                <input type="date" class="form-control" id="contact_date" placeholder="" required="" name="birthday">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_sex">Giới tính *:</label>
                                <input type="text" class="form-control" id="contact_sex" placeholder="" required="" name="gender">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_username">Nickname (nếu có):</label>
                                <input type="text" class="form-control" id="contact_username" placeholder="" name="nickname">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="contact_company">Tên các trường/ trung tâm/ cơ sở giáo dục bé đang theo học:</label>
                                <input type="text" class="form-control" id="contact_company" placeholder="" name="school">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_sponsor">Họ và tên ba/mẹ *:</label>
                                <input type="text" class="form-control" id="contact_sponsor" placeholder="" required="" name="parent">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="contact_phone">Số điện thoại *:</label>
                                <input type="tel" class="form-control" id="contact_phone" placeholder="" required="" name="phone">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="contact_email">Email :</label>
                                <input type="mail" class="form-control" id="contact_email" placeholder="" name="email">
                            </div>
                        </div>
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <label for="contact_message">Nội dung cần tư vấn (nếu có) :</label>
                                <textarea name="content" class="form-control" rows="2" cols="20"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center mt-5">
                        <button type="submit" class="btn btn-warning">Đăng Ký</button>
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
        $(document).ready(function(){
            $(".lien_he").addClass("active");
        })
    </script>
@endsection