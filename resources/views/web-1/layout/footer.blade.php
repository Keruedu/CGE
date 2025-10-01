<footer>
    <div class="box-footer">
        <div class="container">
            <div class="footer-menu-top">
                <ul>
                    <li><a href="{{route("web.trang_chu")}}">Trang Chủ</a></li>
                    <li><a href="{{route("web.ve_chung_toi")}}">Về Chúng Tôi</a></li>
                    <li><a href="{{route("web.tieng_trung_nguoi_lon")}}">Chương Trình Học</a></li>
                    <li><a href="{{route("web.moi_truong_hoc_tap")}}">Môi Trường Học Tập</a></li>
                    <li><a href="{{route("web.lich_hoc")}}">Lịch Học</a></li>
                    <li><a href="{{route("web.lien_he")}}#dang-ky-tu-van">Đăng Ký Nhận Tư Vấn</a></li>
                    <li><a href="{{route("web.post_all",["slug_cat_post"=>"blog"])}}">Blog</a></li>
                    <li><a href="{{route("web.lien_he")}}">Liên Hệ</a></li>
                </ul>
            </div>
            <div class="footer-copyright-bottom">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-7 col-sm-7">
                        <p class="text-center text-sm-left">{!!isset($config_key['copyright']['value']) ? $config_key['copyright']['value'] : null!!}</p>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-5 col-sm-5">
                        <p class="text-center text-sm-right">Follow Us
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
