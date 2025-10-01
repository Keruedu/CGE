@extends('web.layout.main')
@section('title',trans("Giáo dục"))
@section('keywords','')
@section('description','')
@section('image', '')
@section('content')
<article>
    <section>
        <div class="box-slider">
            <div id="myCarousel" class="carousel carousel-fade slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <a href="#"><img src="/style/web/images/slider.png" alt="" class="img-fluid w-100"></a>
                    </div>
                    <div class="carousel-item">
                        <a href="#"><img src="/style/web/images/slider.png" alt="" class="img-fluid w-100"></a>
                    </div>
                    <div class="carousel-item">
                        <a href="#"><img src="/style/web/images/slider.png" alt="" class="img-fluid w-100"></a>
                    </div>
                </div>

                <ol class="carousel-indicators">
                    <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#myCarousel" data-slide-to="1"></li>
                    <li data-target="#myCarousel" data-slide-to="2"></li>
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
    </section>
    <section>
        <div class="box-whychoiseus">
            <div class="container">
                <div class="block-header-title">
                    <h2>{!! trans("Tại Sao Chọn CGE?") !!}</h2>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/wcm/presentation.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>{!! trans("Chương trình đào tạo chuẩn quốc tế") !!}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/wcm/customer.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>{!! trans("Đội ngũ giảng dạy chuyên môn cao") !!}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/wcm/school.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>{!! trans("Cơ sở vật chất hiện đại") !!}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 whychoiseus-color">
                        <div class="whychoiseus-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/wcm/patent.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>{!! trans("Kệt hợp nhiều phương pháp giảng dạy đã được chứng nhận") !!}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="block-whychoiseus-more">
                    <a href="#" class="btn btn-readmore">{!! trans("Xem Thêm") !!}</a>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-study-program">
            <div class="container">
                <div class="block-header-title">
                    <h2>{!! trans("Chương Trình Học") !!}</h2>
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
                                <h3>{!! trans("Chương Trình Tiếng Trung Mầm Non") !!}</h3>
                            </div>
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/study-program.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Kindy Genius (G1-G3)</h3>
                                <ul>
                                    <li>{!! trans("<label>Độ tuổi : </label> Từ 4 - 6 tuổi.") !!}</li>
                                </ul>
                                <button type="button" class="btn btn-readmore">{!! trans("Xem Thêm") !!}</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 study-program-color">
                        <div class="study-program-item">
                            <div class="block-title-cat">
                                <h3>{!! trans("Chương Trình tiếng Trung Tiểu Học") !!}</h3>
                            </div>
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/study-program.png" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <h3>Junior Genius (G4-G7)</h3>
                                <ul>
                                    <li>{!! trans("<label>Độ tuổi : </label> Từ 7 - 10 tuổi.") !!}</li>
                                </ul>
                                <button type="button" class="btn btn-readmore">{!! trans("Xem Thêm") !!}</button>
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
                    <h2>{!! trans("Môi Trường Học Tập") !!}</h2>
                    <h3>Get into an<br>International Chinese Language Environment</h3>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row row-study-environment">
                    <div><a href="/style/web/images/environment-1.png" data-fancybox="images"><img src="/style/web/images/environment-1.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-2.png" data-fancybox="images"><img src="/style/web/images/environment-2.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-3.png" data-fancybox="images"><img src="/style/web/images/environment-3.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-1.png" data-fancybox="images"><img src="/style/web/images/environment-1.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-1.png" data-fancybox="images"><img src="/style/web/images/environment-1.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-2.png" data-fancybox="images"><img src="/style/web/images/environment-2.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-3.png" data-fancybox="images"><img src="/style/web/images/environment-3.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                    <div><a href="/style/web/images/environment-1.png" data-fancybox="images"><img src="/style/web/images/environment-1.png" alt="" class="img-fluid w-100 d-block mx-auto"></a></div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-video-home">
            <div class="container">
                <div class="block-header-title">
                    <h2>Video</h2>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                        <div class="video-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/video/video_114.png" alt="" class="img-fluid"></a>
                                <a class="play" data-fancybox href="https://www.youtube.com/watch?v=HndV87XpkWg&amp;autoplay=1&amp;rel=0&amp;controls=0&amp;showinfo=0"></a>
                            </div>
                            <div class="block-content">
                                <h3><a href="#">{!! trans("Tiêu đề clip") !!}</a></h3>
                                <p>{!! trans("Nội dung clip") !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                        <div class="video-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/video/video_115.png" alt="" class="img-fluid"></a>
                                <a class="play" data-fancybox href="https://www.youtube.com/watch?v=HndV87XpkWg&amp;autoplay=1&amp;rel=0&amp;controls=0&amp;showinfo=0"></a>
                            </div>
                            <div class="block-content">
                                <h3><a href="#">{!! trans("Tiêu đề clip") !!}</a></h3>
                                <p>{!! trans("Nội dung clip") !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                        <div class="video-item">
                            <div class="block-images">
                                <a href="#"><img src="/style/web/images/video/video_116.png" alt="" class="img-fluid"></a>
                                <a class="play" data-fancybox href="https://www.youtube.com/watch?v=HndV87XpkWg&amp;autoplay=1&amp;rel=0&amp;controls=0&amp;showinfo=0"></a>
                            </div>
                            <div class="block-content">
                                <h3><a href="#">{!! trans("Tiêu đề clip") !!}</a></h3>
                                <p>{!! trans("Nội dung clip") !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-newsletter">
            <div class="container">
                <div class="block-header-title">
                    <h2>{!! trans("Đăng Ký Tư Vấn Miễn Phí") !!}</h2>
                    <p>{!! trans("Quý phụ huynh/học viên quan tâm đến chương trình vui lòng điền vào bảng thông tin dưới đây để được tư vấn miễn phí. ") !!}</p>
                </div>
                <form>
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                            <input type="text" class="form-control" name="" placeholder="{!! trans("Họ và tên") !!}" value="">
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                            <input type="email" class="form-control" name="" placeholder="{!! trans("Nhập email") !!}" value="">
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                            <input type="text" class="form-control" name="" placeholder="{!! trans("Nhập số điện thoại") !!}" value="">
                        </div>
                    </div>
                    <div class="block-submit">
                        <button type="button" class="btn btn-readmore" name="button">{!! trans("Đăng Ký") !!}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <section>
        <div class="box-contact-home">
            <div class="container">
                <div class="block-header-title">
                    <h2>{!! trans("Liên Hệ") !!}</h2>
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
                                <li class="contact-phone">0123456789</li>
                                <li class="contact-email">abcdef@gmail.com</li>
                                <li class="contact-address">{!! trans("Số 1322, Đường 3/2, phường 2, quận 11") !!}</li>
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
                <iframe class="embed-responsive-item" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31356.73070789561!2d106.63035987017153!3d10.76594505902441!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752e949d027e49%3A0x393b1836f8742615!2zUXXhuq1uIDExLCBUaMOgbmggcGjhu5EgSOG7kyBDaMOtIE1pbmg!5e0!3m2!1svi!2s!4v1616834818836!5m2!1svi!2s" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>
</article>
@endsection
