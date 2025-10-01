@extends('web.layout.main')
@section('title','Tổ yến')
@section('keywords','')
@section('description','')
@section('image', '')
@section('content')
    <article>
        @if(!empty($data['data_banner_slider']))
        <section>
            <div class="box-slider">
                <div id="myCarousel" class="carousel carousel-fade slide" data-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($data['data_banner_slider'] as $item)
                        <div class="carousel-item active">
                            <a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid w-100"></a>
                        </div>
                        @endforeach
                    </div>

                    <ol class="carousel-indicators">
                        @php $i = 0; @endphp
                        @foreach($data['data_banner_slider'] as $item)
                        <li data-target="#myCarousel" data-slide-to="{{$i}}" class="@if($i == 0) active @endif"></li>
                        @php $i++; @endphp
                        @endforeach
                    </ol>

                    <a class="carousel-control-prev carousel-item-left" href="#myCarousel" data-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </a>
                    <a class="carousel-control-next carousel-item-right" href="#myCarousel" data-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </a>
                </div>
            </div>
        </section>
        @endif
        @if(!empty($data['data_danhmucsanpham']))
        <section>
            <div class="box-collection">
                <div class="container">
                    <div class="row">
                        @foreach($data['data_danhmucsanpham'] as $item)
                        <div class="col-md-6">
                            <a href="{{$item['url']}}">
                                <div class="item-img">
                                <img src="{{$item['photo']}}" alt="" class="img-fluid" style="width: 100%">
                                <div class="title">{!!$item['content']!!}</div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
        <section>
            <div class="box-introdues d-none d-lg-block d-xl-block">
                <div class="container">
                    <div class="block-header-title">
                        {!!isset($config_key['home--tieu-de-yen-sao']['value']) ? $config_key['home--tieu-de-yen-sao']['value'] : null!!}
                    </div>
                    @if(!empty($data['data_chitietsanpham']))
                    <div class="row row-introdues" style="background-image: url('{{isset($config_key['home--tieu-de-yen-sao']['photo']) ? asset($config_key['home--tieu-de-yen-sao']['photo']) : ""}}');">
                        @php $k = 1; @endphp
                        @foreach($data['data_chitietsanpham'] as $item)
                        @if($k % 2 == 1)
                            <div class="col-xl-3 col-lg-4 col-md-5 col-sm-5 col-introdues">
                                <div class="introdues-item">
                                    {!! $item['content'] !!}
                                </div>
                            </div>
                        @else
                            <div class="col-xl-3 col-lg-4 col-md-5 col-sm-5 offset-xl-6 offset-lg-4 offset-md-2 offset-sm-2 col-introdues">
                                <div class="introdues-item">
                                    {!! $item['content'] !!}
                                </div>
                            </div>
                        @endif
                        @php $k++; @endphp
                        @endforeach
                    </div>
                    @endif
                    <div class="block-viewmore">
                        <a href="{{isset($config_key['home--tieu-de-yen-sao']['url']) ? $config_key['home--tieu-de-yen-sao']['url'] : ""}}" class="btn btn-viewmore">XEM SẢN PHẨM</a>
                    </div>
                </div>
            </div>
            <div class="box-introdues d-md-none d-lg-none d-xl-none">
                <div class="container">
                    <div class="block-header-title">
                        {!!isset($config_key['home--tieu-de-yen-sao']['value']) ? $config_key['home--tieu-de-yen-sao']['value'] : null!!}
                    </div>
                    @if(!empty($data['data_chitietsanpham']))
                    <div class="row row-introdues">
                        @foreach($data['data_chitietsanpham'] as $item)
                        <div class="col-12">
                            <div class="introdues-item">
                                <div class="row">
                                    <div class="col-6">
                                        {!! $item['content'] !!}
                                    </div>
                                    <div class="col-6">
                                        <img src="{{$item['photo']}}" alt="Product" style="width: 100%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    <div class="block-viewmore">
                        <a href="{{isset($config_key['home--tieu-de-yen-sao']['url']) ? $config_key['home--tieu-de-yen-sao']['url'] : ""}}" class="btn btn-viewmore">XEM SẢN PHẨM</a>
                    </div>
                </div>
            </div>
        </section>
        @if(!empty($data['data_sp_uathich']))
        <section>
            <div class="box-product-wishlist">
                <div class="container">
                    <div class="block-header-title">
                        <h2>SẢN PHẨM ĐƯỢC ƯA THÍCH</h2>
                    </div>
                    <div class="row mobile-row-10">
                        @foreach($data['data_sp_uathich'] as $item)
                            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-6 mobile-col-10">
                                <div class="product-item">
                                    <div class="block-images">
                                        <a href="{{$item['url']}}" class="front-img"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                                        <a href="{{$item['url']}}" class="back-img"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                                        {{-- <div class="label-bestseller">BÁN CHẠY</div> --}}
                                    </div>
                                    <div class="block-content">
                                        <div class="block-categories"><a href="{{$item['url']}}">{{$item['title_cat']}}</a></div>
                                        <h3><a href="{{$item['url']}}">{{$item['title']}}</a></h3>
                                        <div class="block-price">
                                            @if($item['price_min'] == $item['price_max'])
                                                <span class="min-price">{{ number_format($item['price_min']) }} ₫</span>
                                            @else
                                                <span class="min-price">{{number_format($item['price_min'])}} ₫</span> - <span class="max-price">{{number_format($item['price_max'])}} ₫</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
        <section>
            <div class="box-banner-advertise">
                <a href{{isset($config_key['home--banner-quangcao']['url']) ? $config_key['home--banner-quangcao']['url'] : null}}"><img src="{{isset($config_key['home--banner-quangcao']['photo']) ? asset($config_key['home--banner-quangcao']['photo']) : null}}" alt="" class="img-fluid d-block mx-auto" style="width: 100%"></a>
            </div>
        </section>
        <section>
            <div class="box-market-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                            @if( isset($config_key['home--link-youtube']['value']) && $config_key['home--link-youtube']['value'] != "")
                            <div class="block-video">
                                <div class="embed-responsive embed-responsive-16by9">
                                    <iframe class="embed-responsive-item" src="{{isset($config_key['home--link-youtube']['value']) ? $config_key['home--link-youtube']['value'] : null}}"></iframe>
                                </div>
                            </div>
                            @endif
                            <br>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                            {!!isset($config_key['home-gioithieu']['value']) ? $config_key['home-gioithieu']['value'] : null!!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @if(!empty($data['data_cat_product_tab']))
        <section>
            <div class="box-product-cat-home">
                <div class="container">
                    <div class="block-header-title">
                        <h2>SẢN PHẨM MY BIRDNEST</h2>
                        <ul class="nav nav-tabs justify-content-center" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" data-toggle="tab" href="#categories-all" role="tab">Tất cả</a>
                            </li>
                            @foreach($data['data_cat_product_tab'] as $item)
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-toggle="tab" href="#categories-{{$item['product_cat']['id_cat']}}" role="tab">{{$item['product_cat']['title_cat']}}</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="categories-all" role="tabpanel">
                            <div class="row mobile-row-10">
                                @foreach($data['data_cat_product_tab'] as $item)
                                @if(!empty($item['product']))
                                @foreach($item['product'] as $item_pro)
                                    <div class="col-xl-20 col-lg-3 col-md-4 col-sm-4 col-6 mobile-col-10">
                                        <div class="product-item">
                                            <div class="block-images">
                                                <a href="{{$item_pro['url']}}" class="front-img"><img src="{{$item_pro['photo']}}" alt="" class="img-fluid"></a>
                                                <a href="{{$item_pro['url']}}" class="back-img"><img src="{{$item_pro['photo']}}" alt="" class="img-fluid"></a>
                                            </div>
                                            <div class="block-content">
                                                <div class="block-categories"><a href="{{$item_pro['url']}}">{{$item_pro['title_cat']}}</a></div>
                                                <h3><a href="{{$item_pro['url']}}">{{$item_pro['title']}}</a></h3>
                                                <div class="block-price">
                                                    @if($item_pro['price_min'] == $item_pro['price_max'])
                                                        <span class="min-price">{{ number_format($item_pro['price_min']) }} ₫</span>
                                                    @else
                                                        <span class="min-price">{{number_format($item_pro['price_min'])}} ₫</span> - <span class="max-price">{{number_format($item_pro['price_max'])}} ₫</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                @endif
                                @endforeach
                            </div>
                        </div>
                        @foreach($data['data_cat_product_tab'] as $item)
                        <div class="tab-pane fade" id="categories-{{$item['product_cat']['id_cat']}}" role="tabpanel">
                            <div class="row mobile-row-10">
                                @if(!empty($item['product']))
                                @foreach($item['product'] as $item_pro)
                                    <div class="col-xl-20 col-lg-3 col-md-4 col-sm-4 col-6 mobile-col-10">
                                        <div class="product-item">
                                            <div class="block-images">
                                                <a href="{{$item_pro['url']}}" class="front-img"><img src="{{$item_pro['photo']}}" alt="" class="img-fluid"></a>
                                                <a href="{{$item_pro['url']}}" class="back-img"><img src="{{$item_pro['photo']}}" alt="" class="img-fluid"></a>
                                            </div>
                                            <div class="block-content">
                                                <div class="block-categories"><a href="{{$item_pro['url']}}">{{$item['product_cat']['title_cat']}}</a></div>
                                                <h3><a href="{{$item_pro['url']}}">{{$item_pro['title']}}</a></h3>
                                                <div class="block-price">
                                                    @if($item_pro['price_min'] == $item_pro['price_max'])
                                                        <span class="min-price">{{ number_format($item_pro['price_min']) }} ₫</span>
                                                    @else
                                                        <span class="min-price">{{number_format($item_pro['price_min'])}} ₫</span> - <span class="max-price">{{number_format($item_pro['price_max'])}} ₫</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
        @if(!empty($data['data_doitac']))
        <section>
            <div class="box-partner">
                <div class="container">
                    <div class="row row-partner">
                        @foreach($data['data_doitac'] as $item)
                            <div><a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid d-block mx-auto"></a></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @endif
    </article>
@endsection