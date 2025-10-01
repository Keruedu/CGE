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
        <div class="box-breadcrumb">
            <div class="breadcrumb-header" style="background-image: url(/style/web/images/img-breadcrumb-blog.png);">
                <div class="container">
                    <h2>{{$data['detail_post']['title']}}</h2>
                </div>
            </div>
            <div class="container">
                <ol class="breadcrumb">
                    @foreach($data['breadcrumb'] as $item)
                    <li><a href="{{$item['link']}}">{{$item['title']}}</a></li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
    <section>
        <div class="box-single-post">
            <div class="container">
                <h1>{!! $data['detail_post']['title'] !!}</h1>
                {!! $data['detail_post']['content'] !!}
            </div>
        </div>
    </section>
    <section>
        <div class="box-post-related">
            <div class="container">
                <div class="block-header-title">
                    <h2>Tin Tức Liên Quan</h2>
                </div>
                @if(!empty($data['data_post_relative']))
                <div class="row">
                    @foreach($data['data_post_relative'] as $item)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="post-item">
                            <div class="block-images">
                                <a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
                            </div>
                            <div class="block-content">
                                <div class="block-label">
                                    <label>Blog</label>
                                    <span>2021.03.18</span>
                                </div>
                                <h3><a href="{{$item['url']}}">{{$item['title']}}</a></h3>
                                <p>{{$item['description']}}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </section>
    <section>
        <div class="box-class-experience">
            <div class="container">
                <h2>Lớp Học Trải Nghiệm</h2>
                <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."</p>
                <a href="{{route("web.lien_he")}}#dang-ky-tu-van" class="btn btn-readmore">Đăng Kí Ngay</a>
            </div>
        </div>
    </section>
    <section>
        <div class="box-mapper mb-0">
            <div class="embed-responsive embed-responsive-edit-21by9">
                <iframe class="embed-responsive-item" src="{!!isset($config_key['ban-do']['value']) ? $config_key['ban-do']['value'] : null!!}" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>
    <section>
        <div class="box-info-address-footer">
            <div class="container">
                <ul class="row justify-content-center justify-content-sm-between">
                    <li><img src="/style/web/images/icon_location.png" alt="" class="img-fluid">{!!isset($config_key['dia-chi']['value']) ? $config_key['dia-chi']['value'] : null!!}</li>
                    <li><img src="/style/web/images/icon_phone.png" alt="" class="img-fluid">{!!isset($config_key['dien-thoai']['value']) ? $config_key['dien-thoai']['value'] : null!!}</li>
                    <li><img src="/style/web/images/icon_mail.png" alt="" class="img-fluid">{!!isset($config_key['email']['value']) ? $config_key['email']['value'] : null!!}</li>
                </ul>
            </div>
        </div>
    </section>
</article>
@endsection