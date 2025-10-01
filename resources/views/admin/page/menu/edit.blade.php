@extends('admin.layout.main')
@section('content')
@section('style')
	<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
@endsection
<div class="page-content-wrapper">
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        <!-- BEGIN PAGE HEADER-->
        <!-- BEGIN PAGE BAR -->
        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <a href="{{route('admin.dashboard')}}">Home</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <a href="{{route('admin.menu.index')}}">Danh sách menu</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Sửa menu</span>
                </li>
            </ul>
            <div class="page-toolbar">
                <div id="dashboard-report-range" class="pull-right tooltips btn btn-sm" data-container="body" data-placement="bottom" data-original-title="Change dashboard date range">
                    <i class="icon-calendar"></i>&nbsp;
                    <span class="thin uppercase hidden-xs"></span>&nbsp;
                    <i class="fa fa-angle-down"></i>
                </div>
            </div>
        </div>
        <!-- END PAGE BAR -->
        <!-- BEGIN PAGE TITLE-->
        <h3 class="page-title">Sửa menu
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <form method="POST" action="{{route($route_update,['id'=>$get_detail->id])}}" class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <div class="portlet">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i>Chỉnh sửa </div>
                            <div class="actions btn-set">
                                <button class="btn btn-success">
                                    <i class="fa fa-check"></i> Lưu
                                </button>
                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="tabbable-bordered">
                                <ul class="nav nav-tabs">
                                    <li class="active">
                                        <a href="#tab_general" data-toggle="tab"> General </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab_general">
                                        <div class="form-body">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Sắp xếp
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="number" class="form-control" id="sort" min="0" name="sort" value="{{$get_detail->sort}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Parent
                                                </label>
                                                <div class="col-md-10">
                                                    <select class="form-control" name="parent">
                                                        <option value="0">Parent</option>
                                                        @if(!empty($array_html_menu))
                                                            @foreach($array_html_menu as $item)
                                                                <option 
                                                                    value="{{$item['id']}}" 
                                                                    @if($get_detail->parent == $item['id']) selected="selected" @endif
                                                                    @if($get_detail->id == $item['id']) disabled="disabled" style="background: #ccc;" @endif
                                                                    >
                                                                {{$item['name']}}
                                                                </option>
                                                                @if(!empty($item['child']))
                                                                    @foreach($item['child'] as $item_1)
                                                                        <option 
                                                                            value="{{$item_1['id']}}" 
                                                                            @if($get_detail->parent == $item_1['id']) selected="selected" @endif
                                                                            @if($get_detail->id == $item_1['id']) disabled="disabled" style="background: #ccc;" @endif
                                                                            @if($get_detail->id == $item_1['parent']) disabled="disabled" style="background: #ccc;" @endif
                                                                            >
                                                                        |-- {{$item_1['name']}}
                                                                        </option>
                                                                        @if(!empty($item_1['child']))
                                                                            @foreach($item_1['child'] as $item_2)
                                                                                <option 
                                                                                    value="{{$item_2['id']}}" 
                                                                                    @if($get_detail->parent == $item_2['id']) selected="selected" @endif
                                                                                    @if($get_detail->id == $item_2['id']) disabled="disabled" style="background: #ccc;" @endif
                                                                                    @if($get_detail->id == $item_2['parent']) disabled="disabled" style="background: #ccc;" @endif
                                                                                    disabled="disabled"
                                                                                    style="background: #ccc;"
                                                                                    >
                                                                                |--|-- {{$item_2['name']}}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Tên Menu
                                                    <span class="required"> * </span>
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" id="name" name="name" value="{{$get_detail->name}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Đường dẫn
                                                </label>
                                                <div class="col-md-10">
                                                    <select name="type_url" class="form-control select-link">
												   		<option value="no-select" @if($get_detail->type_url == "no-select") selected="selected" @endif>Chọn loại đường dẫn</option>
                                                        <option value="all-product" @if($get_detail->type_url == "all-product") selected="selected" @endif>Tất cả sản phẩm</option>
                                                        <option value="cat-product" @if($get_detail->type_url == "cat-product") selected="selected" @endif>Danh mục sản phẩm</option>
                                                        <option value="product" @if($get_detail->type_url == "product") selected="selected" @endif>Sản phẩm</option>
												   		<option value="cat-post" @if($get_detail->type_url == "cat-post") selected="selected" @endif>Danh mục bài viết</option>
												   		<option value="post" @if($get_detail->type_url == "post") selected="selected" @endif>Bài viết</option>
												   		<option value="page" @if($get_detail->type_url == "page") selected="selected" @endif>Trang tĩnh</option>
                                                        <option value="contact" @if($get_detail->type_url == "contact") selected="selected" @endif>Trang liên hệ</option>
												   		<option value="other" @if($get_detail->type_url == "other") selected="selected" @endif>Khác</option>
												   	</select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Chi tiết đường dẫn:
                                                </label>
                                                <div class="col-md-10">
                                                    <div class="detail-url">

						   							</div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Target
                                                </label>
                                                <div class="col-md-10">
											   		<select name="attr_target" class="form-control">
												   		<option value="_self" @if($get_detail->attr_target == "_self") selected="selected" @endif>_self (Mở tab hiện tại)</option>
												   		<option value="_blank" @if($get_detail->attr_target == "_blank") selected="selected" @endif>_blank (Mở tab mới)</option>
												   	</select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Hiển thị
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="checkbox" name="status" @if($get_detail->status == 1) checked="checked" @endif>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- END CONTENT BODY -->
</div>
@include('admin.page.general.modal')
@endsection
@section('script')
	<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
		   load_select2();
		});
		function load_select2(){
			$('.js-example-basic-single').select2();
		}
	</script>
	<script type="text/javascript">
		get_type = $('.select-link').val();
		load_url(get_type);
		$(document).on('change', '.select-link', function(){
			load_url($(this).val());
		})
		function load_url(get_type){
			get_type = get_type;
			if(get_type == 'no-select'){
				$('.detail-url').html('');
				return false;
			}
			url = "{{route('admin.menu.ajax_get_list_item_selected',['id'=>':id','type'=>':type','slug'=>':slug'])}}";
			url = url.replace(':id','{{$get_detail->id}}');
			url = url.replace(':type',get_type);
			if(get_type == 'other'){
				url = url.replace(':slug','url');
			}else{
				url = url.replace(':slug','{{($get_detail->url != '')?$get_detail->url:'url'}}');
			}
			 $.ajax({
                type : 'GET', 
                url : url,
                dataType:'text',
                success : function(data){ 
                    $('.detail-url').html(data);
                    load_select2();
                }
            });
            return false;
		}
	</script>
    {{-- Avtive --}}
    <script>
        $('.active--menu').addClass('active open');
    </script>
@endsection