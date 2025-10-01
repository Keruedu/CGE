<header>
    <div class="box-header">
        <!-- Mobile Header -->
        <div class="wsmobileheader clearfix ">
            <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
            <span class="smllogo"><a href="/"><img src="{{isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null}}" width="80" alt="" style="height: 40px;width: auto;" /></a></span>
            {{-- <div class="wslanguage">
                <a href="#" class="current-language"><img src="/style/web/images/flag-vietnam.svg" alt="" class="img-fluid"> VN</a>
                <div class="option-select">
                    <ul>
                        <li><a href="#"><img src="/style/web/images/flag-vietnam.svg" alt="" class="img-fluid"> VN</a></li>
                        <li><a href="#"><img src="/style/web/images/flag-english.svg" alt="" class="img-fluid"> EN</a></li>
                    </ul>
                </div>
            </div> --}}
            <div class="wsminicart clearfix">
                <div class="minicart">
                    <a href="{{route("web.cart")}}">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="number-minicart">{{isset($count_cart_product) ? $count_cart_product : 0}}</span>
                    </a>
                </div>
            </div>
            <div class="ws-searchbox">
                <a href="#" id="show-searchbox-mobile"><i class="fas fa-search"></i></a>
                <div class="block-searchbox-content">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Tìm kiếm sản phẩm...">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="submit">
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 1000 1000" enable-background="new 0 0 1000 1000" xml:space="preserve">
                                    <metadata> Svg Vector Icons : http://www.onlinewebfonts.com/icon </metadata>
                                    <g><g><path d="M957.3,934.7L686.6,664.1c67.7-67.7,112.8-166.9,112.8-270.7C799.4,181.4,628,10,416,10S32.6,181.4,32.6,393.4c0,212,171.4,383.4,383.4,383.4c81.2,0,157.9-27.1,221-72.2l275.2,275.2c13.5,13.5,31.6,13.5,45.1,0C970.8,966.3,970.8,948.3,957.3,934.7z M416,731.7c-185,0-338.3-153.4-338.3-338.3S231,55.1,416,55.1c184.9,0,338.3,153.4,338.3,338.3S600.9,731.7,416,731.7z"></path></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Mobile Header -->
        <div class="box-header-top">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 d-xl-block d-lg-block d-md-none d-sm-none d-none">
                        <div class="block-header-top--logo">
                            <a href="/"><img src="{{isset($config_key['logo']['photo']) ? asset($config_key['logo']['photo']) : null}}" alt="" class="img-fluid" style="height: 65px;"></a>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12">
                        <div class="block-header-top--policy">
                            @if(!empty($slider_dacdiem))
                            @foreach($slider_dacdiem as $item)
                                <div class="policy-item">
                                    <div class="block-images">
                                        <a href="#"><img src="{{asset($item['photo'])}}" alt="" class="img-fluid"></a>
                                    </div>
                                    <div class="block-content">
                                        {!! $item['content'] !!}
                                    </div>
                                </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-header-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-7 col-md-12 col-sm-12">
                        <div class="block-header-bottom--menumain">
                            <div class="wsmainwp clearfix">
                                <nav class="wsmenu clearfix">
                                    <ul class="wsmenu-list">
                                        <li><a class="none-active" href="/">Trang Chủ</a></li>
                                        <li><a href="{{route("web.page_detail",["slug"=>"gioi-thieu"])}}">Giới Thiệu</a></li>
                                        <li><a href="{{route("web.product_all")}}">Sản Phẩm {{-- <i class="fas fa-angle-down"></i> --}}</a>
                                            @if(!empty($view_data_cat))
                                            <div class="wsmegamenu clearfix halfmenu">
                                                <div class="row">
                                                    <ul class="col-lg-6 col-md-12 col-xs-12 link-list">
                                                        @foreach($view_data_cat as $item)
                                                        <li><a href="{{$item['url']}}">{{$item['title']}}</a></li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                            @endif
                                            {{-- <div class="wsmegamenu clearfix halfmenu">
                                                <div class="row">
                                                    <ul class="col-lg-6 col-md-12 col-xs-12 link-list">
                                                        <li class="title"><a href="#">Sản phẩm Tổ Yến</a></li>
                                                        <li><a href="#">Tổ Yến Trắng</a></li>
                                                        <li><a href="#">Tổ Yến Hồng</a></li>
                                                        <li><a href="#">Tổ Yến Huyết</a></li>
                                                        <li><a href="#">Yến Trắng tinh chế vụn</a></li>
                                                    </ul>
                                                    <ul class="col-lg-6 col-md-12 col-xs-12 link-list">
                                                        <li class="title"><a href="#">Sản phẩm bào chế từ Tổ Yến</a></li>
                                                        <li><a href="#">Yến dạng nước</a></li>
                                                        <li><a href="#">Yến dạng viên nén</a></li>
                                                        <li><a href="#">Yến dạng trà</a></li>
                                                        <li><a href="#">Yến dạng bột</a></li>
                                                        <li><a href="#">Bánh ngọt tổ yến</a></li>
                                                        <li><a href="#">Yến cho trẻ em</a></li>
                                                    </ul>
                                                </div>
                                            </div> --}}
                                        </li>
                                        <li><a href="{{asset("huong-dan")}}.html">Hướng Dẫn</a></li>
                                        <li><a href="{{asset("tin-tuc")}}.html">Tin Tức</a></li>
                                        <li><a href="{{route("web.contact")}}">Liên Hệ</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="block-header-bottom--searchbox">
                            <form action="{{route("web.product_all")}}" method="get">
                            <a href="#" id="show-searchbox"><i class="fas fa-search"></i></a>
                            <div class="block-searchbox-content">
                                <div class="input-group">
                                    <input type="text" name="q" class="form-control" placeholder="Tìm kiếm sản phẩm...">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 1000 1000" enable-background="new 0 0 1000 1000" xml:space="preserve">
                                                <metadata> Svg Vector Icons : http://www.onlinewebfonts.com/icon </metadata>
                                                <g><g><path d="M957.3,934.7L686.6,664.1c67.7-67.7,112.8-166.9,112.8-270.7C799.4,181.4,628,10,416,10S32.6,181.4,32.6,393.4c0,212,171.4,383.4,383.4,383.4c81.2,0,157.9-27.1,221-72.2l275.2,275.2c13.5,13.5,31.6,13.5,45.1,0C970.8,966.3,970.8,948.3,957.3,934.7z M416,731.7c-185,0-338.3-153.4-338.3-338.3S231,55.1,416,55.1c184.9,0,338.3,153.4,338.3,338.3S600.9,731.7,416,731.7z"></path></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></g>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                        <div class="block-header-bottom--minicart">
                            <div class="minicart">
                                <a href="{{route("web.cart")}}" class="minicart-icons">
                                    <i class="fas fa-shopping-bag"></i>
                                    <span class="number-minicart">{{isset($count_cart_product) ? $count_cart_product : 0}}</span>
                                    <div class="clearfix"></div>
                                </a>
                                {{-- <div class="nav-cart-dropdown">
                                    <ul class="list-unstyled">
                                        <div class="no-item">
                                            <p>Không có sản phẩm nào trpng giỏ hàng.</p>
                                        </div>
                                        <div class="box-item-minicart">
                                            <li>
                                                <div class="block-image-cart">
                                                    <a href="#"><img src="/style/web/images/dongtrung-247x296.jpg" alt="" class="img-fluid"></a>
                                                </div>
                                                <div class="block-detail">
                                                    <a class="remove-item" href="#" title="Xóa"><i class="fas fa-trash-alt"></i></a>
                                                    <h3><a href="#">Đèn trang trí vách Netviet NV 016</a></h3>
                                                    <p><span class="qualtity">1</span>x<span class="price">690.000₫</span></p>
                                                </div>
                                                <div class="clearfix"></div>
                                            </li>
                                            <li>
                                                <div class="block-image-cart">
                                                    <a href="#"><img src="/style/web/images/dongtrung-247x296.jpg" alt="" class="img-fluid"></a>
                                                </div>
                                                <div class="block-detail">
                                                    <a class="remove-item" href="#" title="Xóa"><i class="fas fa-trash-alt" aria-hidden="true"></i></a>
                                                    <h3><a href="#">Đèn trang trí vách Netviet NV 016</a></h3>
                                                    <p><span class="qualtity">1</span>x<span class="price">690.000₫</span></p>
                                                </div>
                                                <div class="clearfix"></div>
                                            </li>
                                            <li>
                                                <div class="block-image-cart">
                                                    <a href="#"><img src="/style/web/images/dongtrung-247x296.jpg" alt="" class="img-fluid"></a>
                                                </div>
                                                <div class="block-detail">
                                                    <a class="remove-item" href="#" title="Xóa"><i class="fas fa-trash-alt" aria-hidden="true"></i></a>
                                                    <h3><a href="#">Đèn trang trí vách Netviet NV 016</a></h3>
                                                    <p><span class="qualtity">1</span>x<span class="price">690.000₫</span></p>
                                                </div>
                                                <div class="clearfix"></div>
                                            </li>
                                        </div>
                                        <div class="total-price">
                                            Tổng cộng <span class="price-sale float-right">690.000₫</span>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="redirect-checkout">
                                            <a href="#" class="btn btn-cart">GIỎ HÀNG</a>
                                            <a href="#" class="btn btn-checkout">THANH TOÁN</a>
                                        </div>
                                    </ul>
                                </div> --}}
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="col-xl-3 col-lg-5 col-md-12 col-sm-12 d-xl-block d-lg-block d-md-none d-sm-none d-none text-right">
                        <div class="block-header-bottom--hotline">
                            <p>Hotline đặt hàng: <span style="font-size: 18px; font-weight: bold;">{!!isset($config_key['header--hot-line']['value']) ? strip_tags($config_key['header--hot-line']['value']) : null!!}</span></p>
                        </div>
                        {{-- <div class="block-header-bottom--language">
                            <a href="#" class="current-language"><img src="/style/web/images/flag-vietnam.svg" alt="" class="img-fluid"> VN</a>
                            <div class="option-select">
                                <ul>
                                    <li><a href="#"><img src="/style/web/images/flag-vietnam.svg" alt="" class="img-fluid"> VN</a></li>
                                    <li><a href="#"><img src="/style/web/images/flag-english.svg" alt="" class="img-fluid"> EN</a></li>
                                </ul>
                            </div>
                        </div> --}}
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>