@extends('web.layout.main')
@section('title',$data['detail_post']['title'])
@section('keyword',$data['detail_post']['keyword'])
@section('description',$data['detail_post']['meta_description'])
@section('image', '')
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
                    <h3>{{$data['detail_post']['title']}}</h3>
                    @if(!empty($data['breadcrumb']))
                    <ol class="breadcrumb">
                        @foreach($data['breadcrumb'] as $item)
                            <li><a href="{{$item['link']}}">{{$item['title']}}</a></li>
                        @endforeach
                    </ol>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-warpper-single-posts">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12">
                        <h1 style="margin-top: 0;">{!! $data['detail_post']['title'] !!}</h1>
                        <div class="block-info-meta">
                            <ul>
                                <li>Ngày: {{$data['detail_post']['time']}}</li>
                                <li><i class="far fa-file-alt"></i><a href="#"> {{$data['detail_cat_post']['title']}}</a> </li>
                            </ul>
                        </div>
                        <div class="block-warpper-content">
                            {!! $data['detail_post']['content'] !!}
                        </div>
                        @if(!empty($data['data_post_relative']))
                        <section>
                            <div class="box-post-related">
                                <div class="block-header-title">
                                    <h2>TIN TỨC LIÊN QUAN</h2>
                                </div>
                                <div class="row">
                                    @foreach($data['data_post_relative'] as $item)
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                            <div class="post-related-item">
                                                <div class="block-images">
                                                    <a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                                                </div>
                                                <div class="block-content">
                                                    <h3><a href="{{$item['url']}}">{{$item['title']}}</a></h3>
                                                    <p>{{$item['description']}}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                        @endif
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
                        {{-- <div class="sidebar-widget-keyword">
                            <div class="block-header-title">
                                <h2>TỪ KHÓA TÌM KIẾM</h2>
                            </div>
                            <ul>
                                <li><a href="#">ALL</a></li>
                                <li><a href="#">BÁNH NGỌT TỔ YẾN</a></li>
                                <li><a href="#">SẢN PHẨM CHẾ BIẾN TỪ TỔ YẾN</a></li>
                                <li><a href="#">SẢN PHẨM ĐƯỢC ƯA THÍCH</a></li>
                                <li><a href="#">TEA</a></li>
                                <li><a href="#">TẤT CẢ</a></li>
                                <li><a href="#">TỔ YẾN SÀO</a></li>
                                <li><a href="#">YẾN CHO TRẺ EM</a></li>
                                <li><a href="#">YẾN DẠNG BỘT</a></li>
                                <li><a href="#">YẾN DẠNG NƯỚC</a></li>
                                <li><a href="#">YẾN DẠNG TRÀ</a></li>
                                <li><a href="#">YẾN DẠNG VIÊN NÉN</a></li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
</article>
@endsection