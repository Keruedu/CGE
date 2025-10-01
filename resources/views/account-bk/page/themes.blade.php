@php
	$view = "";
	if(isset($_GET['view'])){
		$view=$_GET['view'];
	}else{
		$view = "";
	}
@endphp

@extends('account.layout.main')
@section('title','Giao diện đang bán')
@section('keywords','')
@section('description','')
@section('content')
	<main>
		<div class="container">
			<div class="block-content">
				<div class="row">
					<div class="col-md-3">
						<div class="text-center">
							Số dư: <strong class="text-danger">{{number_format(Auth::user()->balance)}} đ</strong>
						</div>
						<p></p>
					    <a href="{{route('account.index')}}"><button class="btn btn-light btn-aside form-control">Tài khoản</button></a>
					    <a href="{{route('account.transactions')}}"><button class="btn btn-light btn-aside form-control">Lịch sử giao dịch</button></a>
					    <a href="{{route('account.themes')}}"><button class="btn btn-light btn-aside active form-control">Upload & Sản phẩm đang bán</button></a>
					    <a href="{{route('account.download')}}"><button class="btn btn-light btn-aside form-control">Sản phẩm đã mua</button></a>
					    <a href="{{route('account.coin')}}"><button class="btn btn-light btn-aside form-control">Nạp tiền</button></a>
					    <a href="{{route('account.widthdraw')}}"><button class="btn btn-light btn-aside form-control">Rút tiền</button></a>
					    <a href="{{route('user.logout')}}"><button class="btn btn-light btn-aside form-control">Đăng xuất</button></a>
					</div>
					<div class="col-md-9">
						<div class="card">
						    <div class="card-header"><strong>Upload &amp; Sản phẩm đang bán</strong></div>
						    <div class="card-body">
						    	@include('admin.page.general.alert-status')
						    	@if($view == "")
						    	<table id="example" class="table table-striped table-bordered" style="width:100%">
							        <thead>
							            <tr>
							            	<th>#</th>
							            	<th>Tiêu đề</th>
							            	<th>Giá</th>
							            	<th>Tải</th>
							            	<th>Trạng thái</th>
							            	<th>Xóa</th>
							            </tr>
							        </thead>
							        <tbody>
							        	@if(!empty($data_product))
							        	@php $i = 0; @endphp
							        	@foreach($data_product as $item)
							        	@php $i++; @endphp
							        	@php 
					                        $url = route('web.product_detail',['alias_cat_product'=>get_slug_cat_via_product($item->slug),'alias'=>$item->slug]);
					                    @endphp
							        	<tr>
							        		<td>{{$i}}</td>
							                <td><a href="{{$url}}" target="_blank">{{$item->title}}</a></td>
							                <td>{{number_format( $item->price)}}</td>
							                <td><a href="{{$item->link_download}}">Link tải</a></td>
							                <td>@if($item->status == 1) Đã duyệt @else Đang duyệt @endif</td>
							                <td><a href="{{route('account.themes.delete',['id'=>$item->id])}}"  onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a></td>
							        	</tr>
							        	@endforeach
							        	@endif
							        </tbody>
							    </table>
							    <hr>
							    <h1 style="font-size: 20px;"><a href="/account/themes?view=upload" style="background-color: green;color: #FFF;padding: 5px 15px;">Upload & Đăng sản phẩm của bạn</a></h1>
							    @endif
							    @if($view=="upload")
							    <h1 style="font-size: 20px;"><a href="/account/themes" style="background-color: green;color: #FFF;padding: 5px 15px;">Quay lại</a></h1>
							    <div class="form-body">
							    	<form action="" method="POST" enctype="multipart/form-data">
							    		@csrf
	                                    <div class="row">
	                                        <div class="col-md-12">
	                                            <div class="form-group">
	                                                <label class="col-md-2 control-label">Tiêu đề
	                                                    <span class="required"> * </span>
	                                                </label>
	                                                <div class="col-md-12">
	                                                    <input type="text" class="form-control input-title" name="title" value="{{old('title')}}">
	                                                    <input type="hidden" class="form-control input-title" name="slug" value="{{old('slug')}}">
	                                                </div>
	                                            </div>
	                                            <div class="form-group">
	                                                <label class="col-md-2 control-label">Mô tả ngắn
	                                                </label>
	                                                <div class="col-md-12">
	                                                   <textarea name="ck-description" class="form-control" rows="5">{{old('description')}}</textarea>
	                                                </div>
	                                            </div>
	                                            <div class="form-group">
	                                                <label class="col-md-2 control-label">Nội dung
	                                                </label>
	                                                <div class="col-md-12">
	                                                   <textarea name="ck-content">{{old('content')}}</textarea>
	                                                </div>
	                                            </div>
	                                             <div class="form-group">
	                                                <label class="col-md-2 control-label">Link Demo
	                                                </label>
	                                                <div class="col-md-12">
	                                                    <input type="text" class="form-control" name="link_demo" value="{{old('link_demo')}}">
	                                                </div>
	                                            </div>
	                                            <div class="form-group">
	                                                <label class="col-md-2 control-label">Link Download
	                                                </label>
	                                                <div class="col-md-12">
	                                                    <input type="text" class="form-control" name="link_download" value="{{old('link_download')}}">
	                                                </div>
	                                            </div>
	                                        </div>
	                                        <div class="col-md-12">
	                                            <div style="">
	                                                <div class="">
	                                                    <label>Hình ảnh</label><div class="clearfix"></div>
	                                                    <input type="file" name="photo" />
	                                                </div>
	                                                <p></p>
	                                                <div class="">
	                                                    <label >Thuộc danh mục</label>
	                                                    {!!$html_cat_product!!}
	                                                </div>
	                                                <p></p>
	                                                <hr>
	                                                <div class="">
	                                                    <label>Giá bán</label>
	                                                    <input type="number" class="form-control" name="price" value="{{old('price')}}">
	                                                </div>
	                                                <p></p>
	                                            </div>
	                                        </div>
	                                    </div>
	                                    <button type="submit" class="btn btn-success">Upload</button>
                                    </form>
                                </div>
                                @endif
						    </div>

						 </div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection
@section('script')
	<script src="{{asset('style/admin/ckeditor/ckeditor.js')}}"></script>
	<script>
		$(document).ready(function() {
		    $('#example').DataTable({
		    	'order':[ 0, 'desc' ]
		    });
		} );
		CKEDITOR.replace('ck-content', {
            height: 280,
            toolbar: 'Full',
            // filebrowserBrowseUrl: "{{route('upload_editor')}}",
            // filebrowserImageBrowseUrl: '{{route("upload_editor") . "?type=Images"}}',
            // filebrowserFlashBrowseUrl: '{{route("upload_editor") . "?type=Flash"}}',
            // filebrowserUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
            // filebrowserImageUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}",
            // filebrowserFlashUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&amp;type=Flash') }}"
        });
	</script>
	<script type="text/javascript">
        $("input[type='text'].input-title").on('keyup', function() {
            $("input[name='slug']").val(to_slug($(this).val()));
         });
        function to_slug(str){
        str = str.toLowerCase();     
        str = str.replace(/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/g, 'a');
        str = str.replace(/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/g, 'e');
        str = str.replace(/(ì|í|ị|ỉ|ĩ)/g, 'i');
        str = str.replace(/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/g, 'o');
        str = str.replace(/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/g, 'u');
        str = str.replace(/(ỳ|ý|ỵ|ỷ|ỹ)/g, 'y');
        str = str.replace(/(đ)/g, 'd');
        str = str.replace(/([^0-9a-z-\s])/g, '');
        str = str.replace(/(\s+)/g, '-');
        str = str.replace(/^-+/g, '');
        str = str.replace(/-+$/g, '');
        return str;
    }
    </script>
@endsection