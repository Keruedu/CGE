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
                    <a href="{{route('admin.product-variant.index',['id_product'=>$id_product])}}">{{$title_product}}</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Sửa thuộc tính</span>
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
        <h3 class="page-title">Sửa thuộc tính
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
                <form method="POST" action="{{route($route_update,['id_product'=>$id_product,'id'=>$row->id])}}" class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$row->id}}">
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
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label>Hình ảnh</label><div class="clearfix"></div>
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-new thumbnail" style="height: 150px;">
                                                                <img src="{{asset($row->photo)}}" alt="...">
                                                            </div>
                                                            <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                                            <div>
                                                                <span class="btn default btn-file">
                                                                    <span class="fileinput-new"> Chọn Hình </span>
                                                                    <span class="fileinput-exists"> Thay đổi </span>
                                                                    <input type="file" name="photo" />
                                                                    <input type="hidden" name="old_photo" value="{{asset($row->photo)}}" />
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group input-garelly">
                                                        <label class="">Garelly</label>
                                                        <div class="clearfix"></div>
                                                        <div class="fileinput fileinput-new text-center action-add-garelly">
                                                            <span class="btn btn-success btn-round btn-file">
                                                                <span class="">Thêm hình</span>
                                                            </span>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                        <div class="box-garelly">
                                                            @if(!empty($data_meta_photo))
                                                                @foreach($data_meta_photo as $item)
                                                                    <div class="fileinput fileinput-new text-center item-garelly" data-provides="fileinput">
                                                                        <div class="fileinput-new thumbnail">
                                                                            <img src="{{asset($item['images'])}}" alt="...">
                                                                            <input type="hidden" name="id_garelly[]" value="{{$item['id']}}">
                                                                        </div>
                                                                        <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                                                        <div>
                                                                            <a href="#" class="btn btn-danger btn-round fileinput-exists btn-small" data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                                                            <a href="#" class="btn btn-warning btn-round btn-small action-delete-garelly" data-id="{{$item['id']}}"><i class="fa fa-times"></i> Delete</a>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @endif
                                                            <input type="hidden" name="arr_delete_garelly" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div style="border-left: 1px solid #ccc;padding-left: 15px;">
                                                        @if(!empty($list_variant_color))
                                                        <div class="radio-list">
                                                            @php
                                                            @endphp
                                                            @foreach($list_variant_color as $item)
                                                            @php
                                                            $class_bg = '';
                                                            $class_hide = '';
                                                            $class_show_name = 'variant_color';
                                                            if(in_array($item['code'], $arr_color_selected) && $item['code'] != $row->variant_color){
                                                                $class_bg = "style='background: #ccc;'";
                                                                $class_hide = "disabled='disabled'";
                                                                $class_show_name = "";
                                                            }
                                                            @endphp
                                                            <label {!!$class_bg!!}>
                                                                <input type="radio" name="{!!$class_show_name!!}" value="{{$item['code']}}" {!! $class_hide !!} @if($item['code'] == $row->variant_color) checked="checked" @endif>
                                                                <input type="color" name="" value="{{$item['code_color']}}" disabled="disabled">
                                                                {{$item['name']}}
                                                            </label>
                                                            <div style="margin-bottom: 10px;"></div>
                                                            @endforeach
                                                        </div>
                                                        @endif
                                                        <div class="">
                                                            <label>Trạng thái</label>
                                                            <div class="checkbox">
                                                                <label><input type="checkbox" name="status" @if($row->status == 1) checked="checked" @endif> Hiển thị</label>
                                                            </div>
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Giá bán</label>
                                                            <input type="number" class="form-control" name="price" value="{{$row->price}}">
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Giá trước khi giảm</label>
                                                            <input type="number" class="form-control" name="price_before" value="{{$row->price_before}}">
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Số lượng</label>
                                                            <input type="number" class="form-control" name="stock" value="{{$row->stock}}">
                                                        </div>
                                                    </div>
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
    <script type="text/javascript">
        {{-- Garelly --}}
        $(document).on('click','.action-add-garelly', function(){
            html_thumb = '\
                <div class="fileinput fileinput-new text-center item-garelly" data-provides="fileinput">\
                    <div class="fileinput-new thumbnail">\
                        <img src="{{asset('style/admin/img/image_placeholder.jpg')}}" alt="...">\
                    </div>\
                    <div class="fileinput-preview fileinput-exists thumbnail"></div>\
                    <div>\
                        <span class="btn btn-rose btn-round btn-file btn-small">\
                            <span class="fileinput-new">Select image</span>\
                            <span class="fileinput-exists">Change</span>\
                            <input type="file" name="garelly[]" />\
                        </span>\
                        <a href="#" class="btn btn-danger btn-round fileinput-exists btn-small" data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>\
                        <a href="#" class="btn btn-warning btn-round btn-small action-delete-garelly"><i class="fa fa-times"></i> Delete</a>\
                    </div>\
                </div>';
            $('.box-garelly').append(html_thumb);
        })
        arr_delete_garelly = [];
        $(document).on('click', 'a.action-delete-garelly', function(){
            $(this).closest('.item-garelly').remove('.item-garelly');

            id_garelly = $(this).data('id');
            arr_delete_garelly.push(id_garelly);
            $('input[name=arr_delete_garelly]').val(arr_delete_garelly);
            return false;
        })
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--product').addClass('active open');
        $('.active--danhsachsanpham').addClass('active open');
    </script>
@endsection