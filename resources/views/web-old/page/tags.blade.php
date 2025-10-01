@extends('web.layout.main')
@section('title','Tag: ' . $tag)
@section('keywords','')
@section('description','')
@section('image','')
@section('style')
	<style type="text/css">
		.pagination {
		   justify-content: center;
		}
        .block-title{
            font-size: 28px;
            color: #f15b67;
            text-transform: uppercase;
            text-align: center;
        }
        form *,
        input,textarea{
        	font-size: 13px!important;
        }
	</style>
@endsection
@section('content')
	<div class="block-breadcrumb">
		<div class="container">
			<span><a href="{{route('web.home')}}">Trang chủ</a> <i class="fas fa-angle-right"></i></span>
			<span>Tags: {{$tag}}</span>
		</div>
    </div>
    <div class="block-content">
    	<div class="container">
	    	<div class="block-title">Tags: {{$tag}}</div>
	    	<br>
	    	<div class="row">
				@if(!empty($data_post))
				@foreach($data_post as $item)
					<div class="col-sm-6 col-lg-4">
						<div class="item-news">
							<a href="{{route('web.post_detail',['alias_cat_post'=>get_slug_cat_via_post($item['slug']), 'alias'=>$item['slug']])}}">
								<img src="{{asset($item['photo'])}}" alt="{{$item['title']}}" class="img-responsive">
							</a>
							<h3 class="tt-news">
								<a href="{{route('web.post_detail',['alias_cat_post'=>get_slug_cat_via_post($item['slug']), 'alias'=>$item['slug']])}}" title="{{$item['title']}}">{{$item['title']}}</a>
							</h3>
							<div class="article-date"><i class="far fa-calendar-alt"></i> <i>{{date('d-m-Y H:i:s',strtotime($item['created_at']))}}</i></div>
							<div class="short-content">{!!$item['description']!!}</div>
						</div>
					</div>
				@endforeach
				<div class="col-md-12">
					<div style="margin-top: 20px;">
						{{ $data_post->links() }}
					</div>
				</div>
				@endif
			</div>
		</div>
    </div>
@endsection