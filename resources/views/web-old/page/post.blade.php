@extends('web.layout.main')
@section('title',$data['detail_cat_post']['title'])
@section('keyword',$data['detail_cat_post']['keyword'])
@section('description',$data['detail_cat_post']['meta_description'])
@section('image','')
@section('content')
<article>
	<section>
		<div class="box-breadcrumb" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
			<div class="container">
				<div class="block-title">
					<h3>{{$data['detail_cat_post']['title']}}</h3>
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
	@if(!empty($data['data_post']) )
	<section>
		<div class="box-warpper-posts">
			<div class="container">
				<div class="row">
					@foreach($data['data_post'] as $item)
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
							<div class="post-item">
								<div class="block-images">
									<a href="{{$item['url']}}"><img src="{{$item['photo']}}" alt="" class="img-fluid"></a>
								</div>
								<div class="block-content">
									<h3><a href="{{$item['url']}}" style="text-transform: uppercase;">{{$item['title']}}</a></h3>
									<p>{{$item['description']}}</p>
								</div>
							</div>
						</div>
					@endforeach
				</div>
				
				<div class="box-pagination">
					<nav>
						{{ $data['list_post_pagination']->links() }}
						{{-- <ul class="pagination justify-content-center">
							<li class="active page-item"><a href="#" class="page-link">1</a></li>
							<li class="page-item"><a href="#" class="page-link">2</a></li>
							<li class="page-item"><a href="#" class="page-link">3</a></li>
						</ul> --}}
					</nav>
				</div>
			</div>
		</div>
	</section>
	@endif
</article>
@endsection
@section("script")
	<script>
		$(".pagination").addClass("justify-content-center");
	</script>
@endsection