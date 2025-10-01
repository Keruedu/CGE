<header>
    <div class="box-header">
        <!-- Mobile Header -->
        <div class="wsmobileheader clearfix ">
            <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
            <span class="smllogo"><a href="{{route("web.trang_chu")}}"><img src="{!!isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null!!}" width="80" alt=""/></a></span>
        </div>
        <!-- Mobile Header -->
        <div class="box-header-top">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4">
                        <div class="block-header-top--logo">
                            <a href="{{route("web.trang_chu")}}"><img src="{!!isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null!!}" alt="" class="img-fluid" style="height: 50px;"></a>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8">
                        <div class="block-header-top--menumain">
                            <div class="wsmainwp clearfix">
                                <nav class="wsmenu clearfix">
                                    <ul class="wsmenu-list">
                                        <li><a class="trang_chu" href="{{route("web.trang_chu")}}">TRANG CHỦ</a></li>
                                        <li><a class="ve_chung_toi" href="{{route("web.ve_chung_toi")}}">VỀ CHÚNG TÔI</a></li>
                                        <li><a class="chuong_trinh_hoc" href="{{route("web.tieng_trung_nguoi_lon")}}">CHƯƠNG TRÌNH HỌC</a></li>
                                        {{-- <li><a href="{{route("web.tieng_trung_nguoi_lon")}}">CHƯƠNG TRÌNH HỌC <span class="wsarrow"></span></a>
                                            <ul class="sub-menu">
                                                <li aria-haspopup="true"><a href="#">Menu L.v 1</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 2</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 3</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 4</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 5</a></li>
                                            </ul>
                                        </li> --}}
                                        <li><a class="moi_truong_hoc_tap" href="{{route("web.moi_truong_hoc_tap")}}">MÔI TRƯỜNG HỌC TẬP</a></li>
                                        <li><a class="lich_hoc" href="{{route("web.lich_hoc")}}">LỊCH HỌC</a></li>
                                        <li><a class="dang_ky_nhan_tu_van" href="{{route("web.lien_he")}}#dang-ky-tu-van">ĐĂNG KÝ NHẬN TƯ VẤN</a></li>
                                        <li><a class="post_all" href="{{route("web.post_all",["slug_cat_post"=>"blog"])}}">BLOG</a></li>
                                        <li><a class="lien_he" href="{{route("web.lien_he")}}">LIÊN HỆ</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
