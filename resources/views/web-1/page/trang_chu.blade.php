@extends('web.layout.main')
@section('title','Giáo dục')
@section('keywords','')
@section('description','')
@section('image', '')
@section('content')
<article>
    <section>
        @if(!empty($data['data_banner_slider']))
        <div class="box-slider">
            <div id="myCarousel" class="carousel carousel-fade slide" data-ride="carousel">
                <div class="carousel-inner">
                    @foreach($data['data_banner_slider'] as $key => $item)
                    <div class="carousel-item @if($key == 0) active @endif">
                        <a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid w-100"></a>
                    </div>
                    @endforeach
                </div>

                 <ol class="carousel-indicators">
                    @foreach($data['data_banner_slider'] as $key => $item)
                    <li data-target="#myCarousel" data-slide-to="{{$key}}" class="@if($key == 0) active @endif"></li>
                    @endforeach
                </ol>

                <a class="carousel-control-prev carousel-item-left" href="#myCarousel" data-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </a>
                <a class="carousel-control-next carousel-item-right" href="#myCarousel" data-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </a>

            </div>
            <div class="block-welcome-slider">
                <h3>With CGE – Get Chinese, Get more Fun</h3>
            </div>
        </div>
        @endif
    </section>
    <section>
        <div class="box-whychoiseus">
            <div class="container">
                <div class="block-header-title">
                    <h2>Tại Sao Chọn CGE?</h2>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item" onclick="location.href='{{route("web.tieng_trung_nguoi_lon")}}'" style="cursor: pointer;">
                            <div class="block-images">
                                <a href="#" onclick="return false;"><img src="/style/web/images/wcm/presentation.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Chương trình đào tạo chuẩn quốc tế</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item" onclick="location.href='{{route("web.ve_chung_toi")}}'" style="cursor: pointer;">
                            <div class="block-images">
                                <a href="#" onclick="return false;"><img src="/style/web/images/wcm/customer.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Đội ngũ giảng dạy chuyên môn cao</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item" onclick="location.href='{{route("web.moi_truong_hoc_tap")}}'" style="cursor: pointer;">
                            <div class="block-images">
                                <a href="#" onclick="return false;"><img src="/style/web/images/wcm/school.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Cơ sở vật chất hiện đại</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item" onclick="location.href='{{route("web.tieng_trung_nguoi_lon")}}'" style="cursor: pointer;">
                            <div class="block-images">
                                <a href="#" onclick="return false;"><img src="/style/web/images/wcm/patent.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Kệt hợp nhiều phương pháp giảng dạy đã được chứng nhận</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="block-whychoiseus-more">
                    <a href="{{route("web.ve_chung_toi")}}" class="btn btn-readmore">Xem Thêm</a>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-study-program">
            <div class="container">
                <div class="block-header-title">
                    <h2>Chương Trình Học</h2>
                    <ul>
                        <li>Play</li>
                        <li>Learn</li>
                        <li>Grown</li>
                    </ul>
                </div>
                <div class="block-charts-statistic">
                    <img src="/style/web/images/program_study/charts_column.png" alt="" class="img-fluid">
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 study-program-color">
                        <div class="study-program-item">
                            <div class="block-title-cat">
                                <h3>Chương Trình Tiếng Trung Mầm Non</h3>
                            </div>
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/study-program-1.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Kindy Genius (G1-G3)</h3>
                                <ul>
                                    <li><label>Độ tuổi : </label> Từ 4 - 6 tuổi.</li>
                                </ul>
                                <button type="button" class="btn btn-readmore" onclick="location.href='{{route("web.tieng_trung_nguoi_lon")}}'+'#chuong-trinh-1'">Xem Thêm</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 study-program-color">
                        <div class="study-program-item">
                            <div class="block-title-cat">
                                <h3>Chương Trình tiếng Trung Tiểu Học</h3>
                            </div>
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/study-program.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Junior Genius (G4-G7)</h3>
                                <ul>
                                    <li><label>Độ tuổi : </label> Từ 7 - 10 tuổi.</li>
                                </ul>
                                <button type="button" class="btn btn-readmore" onclick="location.href='{{route("web.tieng_trung_nguoi_lon")}}'+'#chuong-trinh-2'">Xem Thêm</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-study-environment edit-style-slick">
            <div class="block-header-title">
                <div class="container">
                    <h2>Môi Trường Học Tập</h2>
                    <h3>International Chinese Language Environment</h3>
                </div>
            </div>
            <div class="container-fluid">
                @if(!empty($data['list_images_folder']))
                <div class="row row-study-environment">
                    @foreach($data['list_images_folder'] as $item)
                        <div><a href="{{asset($item)}}" data-fancybox="images"><img src="{{asset($item)}}" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </section>
    <section>
        @if(!empty($data['data_video_clip']))
        <div class="box-video-home">
            <div class="container">
                <div class="block-header-title">
                    <h2>Video</h2>
                </div>
                <div class="row">
                    @foreach($data['data_video_clip'] as $key => $item)
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                        <div class="video-item">
                            <div class="block-images">
                                <a href="#"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                                <a class="play" data-fancybox href="{{$item['content']}}"></a>
                            </div>
                            <div class="block-content">
                                <h3><a href="#">{{$item['title']}}</a></h3>
                                <p>{{$item['description']}}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </section>
    <section>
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
    </section>
    <section>
        <div class="box-contact-home">
            <div class="container">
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
    <section>
        <div class="box-mapper">
            <div class="embed-responsive embed-responsive-edit-21by9">
                <iframe class="embed-responsive-item" src="{!!isset($config_key['ban-do']['value']) ? $config_key['ban-do']['value'] : null!!}" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>
</article>
@endsection
@section('script')
    <script>
        $(document).ready(function(){
            $(".trang_chu").addClass("active");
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
