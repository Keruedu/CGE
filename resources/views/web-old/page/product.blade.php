@extends('web.layout.main')
@section('title',$data['detail_cat_product']['title'])
@section('keyword',$data['detail_cat_product']['keyword'])
@section('description',$data['detail_cat_product']['description'])
@section('image','')
@section('style')
    <style>
        #cssmenu ul ul{
            display: initial;
        }
        #cssmenu > ul > li.has-sub > a span{
            background:initial;
        }
    </style>
@endsection
@section('content')
<article>
    <section>
        <div class="box-breadcrumb" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
            <div class="container">
                <div class="block-title">
                    <h3>{{$data['detail_cat_product']['title']}}</h3>
                    <ol class="breadcrumb">
                        @if(!empty($data['breadcrumb']))
                        @foreach($data['breadcrumb'] as $item)
                            <li><a href="{{$item["link"]}}">{{$item["title"]}}</a></li>
                        @endforeach
                        @endif
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-warpper-shops">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12">
                        {{-- <div class="block-heading-filter">
                            <h3>Có tất cả 4 sản phẩm</h3>
                            <form>
                                <div class="form-group">
                                    <select class="form-control">
                                        <option value="manual">Sản phẩm nổi bật</option>
                                        <option value="price-ascending">Giá: Tăng dần</option>
                                        <option value="price-descending">Giá: Giảm dần</option>
                                        <option value="title-ascending">Tên: A-Z</option>
                                        <option value="title-descending">Tên: Z-A</option>
                                        <option value="created-ascending">Cũ nhất</option>
                                        <option value="created-descending">Mới nhất</option>
                                        <option value="best-selling">Bán chạy nhất</option>
                                        <option value="quantity-descending">Tồn kho: Giảm dần</option>
                                    </select>
                                </div>
                            </form>
                        </div> --}}
                        <div class="row">
                            @if(!empty($data['data_product']))
                            @foreach($data['data_product'] as $item)
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                <div class="product-item">
                                    <div class="block-images">
                                        <a href="{{$item['url']}}" class="front-img"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                                        <a href="{{$item['url']}}" class="back-img"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                                        {{-- <div class="label-bestseller">BÁN CHẠY</div> --}}
                                    </div>
                                    <div class="block-content">
                                        <div class="block-categories"><a href="#">{{$item['title_cat']}}</a></div>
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
                            <div class="box-pagination">
                                <nav>
                                    {{ $data['list_product']->links() }}
                                </nav>
                            </div>
                            @else
                            <div class="alert alert-danger" style="width: 100%;font-size: 13px">Không tìm thấy sản phẩm</div>
                            @endif
                        </div>
                        
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                        <div class="sidebar-widget-categories">
                            <div class="block-header-title">
                                <h2>DANH MỤC SẢN PHẨM</h2>
                            </div>
                            @if(!empty($data['data_cat']))
                            <div id="cssmenu">
                                <ul>
                                    @foreach($data['data_cat'] as $item)
                                        <li class="has-sub"><a href="{{$item["url"]}}"><span>{{$item["title"]}} ({{$item["count"]}})</span></a>
                                            @if(!empty($item["child"]))
                                            <ul >
                                            @foreach($item["child"] as $item_child)
                                            <li><a href="{{$item_child["url"]}}"><span>{{$item_child["title"]}} ({{$item_child["count"]}})</span></a></li>
                                            @endforeach
                                            </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                        @if(!empty($data['data_post_huongdan']))
                        <div class="sidebar-widget-policy">
                            <ul>
                                @foreach($data['data_post_huongdan'] as $item)
                                    <li><a href="{{$item["url"]}}">{{$item["title"]}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        @if(!empty($data['detail_cat_product']) && $data['detail_cat_product']['content'] != '')
        <div class="box-introdues-shops" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
            <div class="container">
                {!!$data['detail_cat_product']['content']!!}
            </div>
        </div>
        @endif
    </section>
</article>
@endsection
@section("script")
    <script>
        $(".pagination").addClass("justify-content-center");
    </script>
@endsection