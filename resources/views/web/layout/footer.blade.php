<footer>
    <div class="box-footer">
        <div class="container">
            <div class="footer-menu-top">
                <ul>
                    <li><a href="{{route("web.trang_chu")}}">{!! trans("Trang Chủ") !!}</a></li>
                    <li><a href="{{route("web.ve_chung_toi")}}">{!! trans("Về Chúng Tôi") !!}</a></li>
                    <li><a href="{{route("web.tieng_trung_nguoi_lon")}}">{!! trans("Tiếng Trung Người Lớn") !!}</a></li>
                    <li><a href="{{route("web.tieng_trung_tre_em")}}">{!! trans("Tiếng Trung Trẻ Em") !!}</a></li>
                    <li><a href="{{route("web.moi_truong_hoc_tap")}}">{!! trans("Môi Trường Học Tập") !!}</a></li>
                    <li><a href="{{route("web.lich_hoc")}}">{!! trans("Lịch Học") !!}</a></li>
                    <li><a href="{{route("web.lien_he")}}#dang-ky-tu-van">{!! trans("Đăng Ký Nhận Tư Vấn") !!}</a></li>
                    <li><a href="{{route("web.post_all",["slug_cat_post"=>"blog"])}}">{!! trans("Tin tức") !!}</a></li>
                    <li><a href="{{route("web.lien_he")}}">{!! trans("Liên Hệ") !!}</a></li>
                </ul>
            </div>
            <div class="footer-copyright-bottom">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-7 col-sm-7">
                        <p class="text-center text-sm-left">{!!isset($config_key['copyright']['value']) ? $config_key['copyright']['value'] : null!!}</p>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-5 col-sm-5">
                        <p class="text-center text-sm-right">Follow Us
                            <a href="https://www.tiktok.com/@cge_hoanguquocte/" target="_blank"><i class="fab fa-tiktok">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14px" height="15px" viewBox="0 0 448 512">
                                        <path stroke="#fff" stroke-width="3" fill="currentColor" d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/>
                                    </svg></i></a>
                            <a href="https://www.facebook.com/CGEHOANGUQUOCTE?mibextid=b06tZ0" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/cge_hoanguquocte/" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.youtube.com/@cge_hoanguquocte/" target="_blank"><i class="fab fa-youtube"></i></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

