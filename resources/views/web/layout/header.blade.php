@php
    $lang = ['vi','en','zh-Hans'];
    $currentLanguage = Session::get('lang') ?? 'vi';
    $filtered = Arr::where($lang, function ($value, $key) use ($currentLanguage) {
        return $value != $currentLanguage;
    });
@endphp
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
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-3">
                        <div class="block-header-top--logo">
                            <a href="{{route("web.trang_chu")}}"><img src="{!!isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null!!}" alt="" class="img-fluid" style="height: 50px;"></a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-10 col-md-9 col-sm-9">
                        <div class="block-header-top--menumain">
                            <div class="wsmainwp clearfix">
                                <nav class="wsmenu clearfix">
                                    <ul class="wsmenu-list">
                                        <li>
                                            <a class="ve_chung_toi" href="{{route("web.ve_chung_toi")}}">{!! trans("VỀ CHÚNG TÔI") !!} <span class="wsarrow"></span></a>
                                            <ul class="sub-menu">
                                                <li aria-haspopup="true"><a class="moi_truong_hoc_tap" href="{{route("web.moi_truong_hoc_tap")}}">{!! trans("MÔI TRƯỜNG HỌC TẬP") !!}</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a class="khoa_hoc_tieng_trung" href="#">{!! trans("KHÓA HỌC TIẾNG TRUNG") !!} <span class="wsarrow"></span></a>
                                            <ul class="sub-menu">
                                                <li aria-haspopup="true"><a class="tieng_trung_nguoi_lon" href="{{route("web.tieng_trung_nguoi_lon")}}">{!! trans("TIẾNG TRUNG NGƯỜI LỚN") !!}</a></li>
                                                <li aria-haspopup="true"><a class="tieng_trung_tre_em" href="{{route("web.tieng_trung_tre_em")}}">{!! trans("TIẾNG TRUNG TRẺ EM") !!}</a></li>
                                            </ul>
                                        </li>
                                        <li><a class="tu_van_khoa_hoc" href="{{route("web.lien_he")}}">{!! trans("TƯ VẤN KHOÁ HỌC") !!}</a></li>
                                        {{-- <li><a href="{{route("web.tieng_trung_nguoi_lon")}}">CHƯƠNG TRÌNH HỌC <span class="wsarrow"></span></a>
                                            <ul class="sub-menu">
                                                <li aria-haspopup="true"><a href="#">Menu L.v 1</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 2</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 3</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 4</a></li>
                                                <li aria-haspopup="true"><a href="#">Menu L.v 5</a></li>
                                            </ul>
                                        </li> --}}
{{--                                        <li><a class="dang_ky_nhan_tu_van" href="{{route("web.lien_he")}}#dang-ky-tu-van">{!! trans("ĐĂNG KÝ NHẬN TƯ VẤN") !!}</a></li>--}}

{{--                                        <li><a class="lien_he" href="{{route("web.lien_he")}}">{!! trans("LIÊN HỆ") !!}</a></li>--}}
                                        <li><a class="lich_hoc" href="{{route("web.lich_hoc")}}">{!! trans("LỊCH HỌC") !!}</a></li>
                                        <li>
                                            <a class="post_all" href="{{route("web.post_all",["slug_cat_post"=>"blog"])}}">{!! trans("BẢN TIN") !!} <span class="wsarrow"></span></a>
                                             <ul class="sub-menu">
                                                <li><a class="chia_se" href="{{route("web.post_all",["slug_cat_post"=>"kien-thuc"])}}">{!! trans("KIẾN THỨC") !!}</a></li>
                                                <li><a class="su_kien" href="{{route("web.post_all",["slug_cat_post"=>"su-kien"])}}">{!! trans("SỰ KIỆN") !!}</a></li>
                                                <li><a class="tuyen_dung" href="{{route("web.post_all",["slug_cat_post"=>"tuyen-dung"])}}">{!! trans("TUYỂN DỤNG") !!}</a></li>
                                            </ul>
                                        </li>
                                        <li class="flags">
                                            <a href="#"><img src="{{"style/web/images/flag/$currentLanguage.png"}}" alt="{{$currentLanguage}}"></a>
                                            <ul class="sub-menu">
                                                @foreach ($filtered as $lang)
                                                    <a aria-haspopup="true" href="{{route("web.lang",["lang"=>$lang])}}"><img src="{{"style/web/images/flag/$lang.png"}}" alt="{{$lang}}"></a>
                                                @endforeach
                                            </ul>
                                        </li>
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
