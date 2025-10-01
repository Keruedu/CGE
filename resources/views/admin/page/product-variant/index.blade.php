@extends('admin.layout.main')
@section('content')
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
                    <a href="{{route('admin.product.index')}}">Danh sách sản phẩm</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>{{$title_product}}</span>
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
        <h3 class="page-title"> Thuộc tính Sản phẩm
            <small></small>
        </h3>
        <div class="text-danger">
            <strong>{{$title_product}}</strong>
        </div>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="portlet light bordered">
                    <div class="portlet-body">
                        <div class="table-toolbar">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="btn-group">
                                        <a href="{{route($route_create,['id_product'=>$id_product])}}">
                                        <button id="sample_editable_1_new" class="btn sbold green"> Thêm màu
                                            <i class="fa fa-plus"></i>
                                        </button>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    
                                </div>
                            </div>
                            <br>
                            <div class="row">
		                		<form action="{{route($route_index,['id_product'=>$id_product])}}" method="GET">
			                		<div class="col-md-3">
			                			@php 
				                			$get_status = isset($_GET['status']) ? $_GET['status'] : ''; 
				                		@endphp
			                			<select class="form-control" name="status">
					                		<option value="">--Trạng thái--</option>
					                		<option value="1" @if($get_status == '1') selected="selected" @endif>Hiển thị</option>
					                		<option value="0" @if($get_status == '0') selected="selected" @endif>Ẩn</option>
					                	</select>
			                		</div>
			                		<div class="col-md-3">
			                			<button type="submit" class="btn btn-success">Lọc nội dung</button>
			                		</div>
		                		</form>
		                	</div>
                        </div>
                        <table class="dataTable table table-striped table-no-bordered " id="example" style="width:100%">
	                        <thead>
	                            <tr>
                                    <th style="width: 50px;text-align: center;">Thứ tự</th>
	                                <th>Thuộc tính</th>
                                    <th style="width: 70px;text-align: center;">Giá bán</th>
                                    <th style="width: 70px;text-align: center;">Giá chưa giảm</th>
	                                <th style="width: 70px;text-align: center;">Hiển thị</th>
	                                <th style="width: 150px;text-align: center;" class="disabled-sorting text-right">Hành động</th>
	                            </tr>
	                        </thead>
	                        <tbody>
	                        	@if(!empty($data))
	                        		@foreach($data as $item)
	                        			<tr class="row-{{$item->id}}">
                                            <td>
                                                <input style="width:50px;" type="number" value="{{$item->sort}}" class="input-sort" data-id="{{$item->id}}" data-url="{{route('admin.product-variant.ajax_update_sort',['id_product'=>$id_product,'id'=>$item->id])}}">
                                            </td>
                                            <td>
                                                @if(!empty($item->variant_color))
                                                <div>
                                                    @if(get_color_of_code($item->variant_color))
                                                        <input type="color" name="" value="{{get_hex_color_of_code($item->variant_color)}}" disabled="disabled">
                                                        <strong>{{get_color_of_code($item->variant_color)}}</strong>
                                                    @else
                                                        Đã xóa (code: {{$item->variant_color}})
                                                    @endif
                                                </div>
                                                @endif
                                                @if(!empty($item->variant_size))
                                                    <div>Kích thước: <strong>{{get_size_of_code($item->variant_size)}}</strong></div>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span style="color: red;font-weight: bold;">{{number_format($item->price)}} đ</span>
                                            </td>
                                            <td class="text-center">
                                                {{number_format($item->price_before)}} đ
                                            </td>
			                                <td style="text-align: center;">
			                                	<div class="checkbox checkbox-format">
				                                    <label style="margin:0">
				                                        <input type="checkbox" class="click-status click-status-{{$item->id}}" data-url="{{route($route_update_status_ajax,['id'=>$item->id,'id_product'=>$id_product])}}"  @if($item->status == 1) checked="checked" @endif>
				                                    </label>
				                                </div>
			                                </td>
			                                <td class="text-center">
                                                <a href="#" class="btn btn-simple btn-success btn-icon" title="Thêm kích thước" onclick="myModal_add_size({{$id_product}},{{$item->id}});return false;"><i class="fa fa-plus" aria-hidden="true"></i></a>
			                                    <a href="{{route($route_edit,['id'=>$item->id,'id_product'=>$id_product])}}" class="btn btn-simple btn-info btn-icon" title="Sửa"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
			                                    <a href="#" onclick="action_delete('{{route($route_delete,['id'=>$item->id,'id_product'=>$id_product])}}');return false;" class="btn btn-simple btn-danger btn-icon" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i></a>

                                                {{-- Modal --}}
                                                <div class="modal fade" id="myModal-add-size-{{$item->id}}">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Thêm kích thước</h4>
                                                            </div>
                                                            <!-- Modal body -->
                                                            <form action="{{route('admin.product-variant.update_size',['id_product'=>$id_product,'id_child'=>$item['id']])}}" method="POST">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="text-right"><a onclick="add_row_size({{$id_product}},{{$item->id}})" href="#" class="btn btn-simple btn-primary btn-icon" title="Thêm mới" onclick=""><i class="fa fa-plus" aria-hidden="true"></i> Thêm</a></div><p></p>
                                                                    <table style="width:100%" class="table-add-on table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Vị trí</th>
                                                                                <th>Kích thước</th>
                                                                                <th>Kho</th>
                                                                                <th>Trạng thái</th>
                                                                                <th></th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if(!empty($data_size[$item->id]))
                                                                            @foreach($data_size[$item->id] as $value)
                                                                                <tr>
                                                                                    <td style="width: 100px;">
                                                                                        <input type="number" name="add_sort[]" class="form-control" value="{{$value['sort']}}">
                                                                                    </td>
                                                                                    <td>
                                                                                        <select class="form-control" name="add_size[]">
                                                                                            @if(!empty($list_variant_size))
                                                                                            @foreach($list_variant_size as $size)
                                                                                            <option value="{{$size['code']}}" @if($value['code_size'] == $size['code']) selected="selected" @endif>{{$size['name']}}</option>
                                                                                            @endforeach
                                                                                            @endif
                                                                                        </select>
                                                                                    </td>
                                                                                    <td style="width: 150px;">
                                                                                        <input type="number" name="add_stock[]" class="form-control" value="{{$value['stock']}}">
                                                                                    </td>
                                                                                    <td>
                                                                                        <select class="form-control" name="add_status[]">
                                                                                            <option value="1" @if($value['status'] == 1) selected="selected" @endif >Hiện</option>
                                                                                            <option value="0" @if($value['status'] == 0) selected="selected" @endif >Ẩn</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td style="width: 30px;">
                                                                                        <a href="#" onclick="return false;" class="btn btn-simple btn-danger btn-icon remove_row_size" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <!-- Modal footer -->
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary">Lưu</button>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Đóng</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
			                                </td>
			                            </tr>
	                        		@endforeach
	                        	@endif
	                        </tbody>
	                    </table>
                    </div>
                </div>
                <!-- END EXAMPLE TABLE PORTLET-->
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- END CONTENT BODY -->
</div>
@include('admin.page.general.modal')
@endsection
@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#example').DataTable( {
                "order": [[ 0, "asc" ]]
            });
        });
    </script>
	<script>
		function action_delete(url){
            $('#modal-delete').modal('show');
            $('.url-delete').attr('href',url);
        }

        $(document).on('click','.click-status',function(){
            this_url = $(this).data('url');
            $.ajax({
                url: this_url,
                type: "POST",
                dataType: 'html',
                data: "_token={{ csrf_token() }}",
                success: function(data){
                    result = jQuery.parseJSON(data); 
                }
            });
        })
        $(document).on('input', '.input-sort', function(){
            this_url = $(this).data('url');
            this_sort = $(this).val();
            $.ajax({
                url: this_url,
                type: "POST",
                dataType: 'html',
                data: {_token:'{{ csrf_token() }}',sort:this_sort},
                success: function(data){
                    result = jQuery.parseJSON(data); 
                    if(result.status == 'true'){
                        
                    }else{
                        
                    }
                }
            });
        })
	</script>
    <script>
        function myModal_add_size(id_product,id_child){
            $("#myModal-add-size-"+id_child).modal('show');
            return false;
        }
        function add_row_size(id_product,id_child){
            html_add_color = '\
            <tr>\
                <td style="width: 100px;">\
                    <input type="number" name="add_sort[]" class="form-control">\
                </td>\
                <td>\
                    <select class="form-control" name="add_size[]">\
                        @if(!empty($list_variant_size))
                        @foreach($list_variant_size as $item)
                        <option value="{{$item['code']}}">{{$item['name']}}</option>\
                        @endforeach
                        @endif
                    </select>\
                </td>\
                <td style="width: 150px;">\
                    <input type="number" name="add_stock[]" class="form-control">\
                </td>\
                <td>\
                    <select class="form-control" name="add_status[]">\
                        <option value="1">Hiện</option>\
                        <option value="0">Ẩn</option>\
                    </select>\
                </td>\
                <td style="width: 30px;">\
                    <a href="#" class="btn btn-simple btn-danger btn-icon remove_row_size" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i></a>\
                </td>\
            </tr>';
            $("#myModal-add-size-"+id_child+" table tbody").append(html_add_color);
        }
        $(document).on('click','.remove_row_size',function(){
            $(this).closest('tr').remove();
        })
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--danhsachsanpham').addClass('active open');
        $('.active--product').addClass('active open');
    </script>
@endsection
