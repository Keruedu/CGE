@extends('admin.layout.main')
@section('style')
    <link rel="stylesheet" type="text/css" href="{{asset('style/admin/selects/chosen.min.css')}}">
    <style type="text/css">
        .chosen-container{
            width: 100%!important;
        }
    </style>
@endsection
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
                    <span>Sửa sản phẩm</span>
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
        <h3 class="page-title">Sửa sản phẩm
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <form method="POST" action="{{route($route_update,['id'=>$row->id])}}" class="form-horizontal" enctype="multipart/form-data">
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
                                    <li>
                                        <a href="#tab_attibute" data-toggle="tab"> Cấu hình đa thuộc tính </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab_general">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Tiêu đề
                                                            <span class="required"> * </span>
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control input-title" name="title" value="{{$row->title}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Slug
                                                            <span class="required"> * </span>
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" name="slug" value="{{$row->slug}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Mô tả
                                                        </label>
                                                        <div class="col-md-10">
                                                           <textarea name="ck-description" class="form-control" rows="5">{{$row->description}}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Nội dung
                                                        </label>
                                                        <div class="col-md-10">
                                                           <textarea name="ck-content">{{$row->content}}</textarea>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Tiêu đề (SEO)
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" name="seo_title" value="{{$row->seo_title}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Keywork (SEO)
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" name="seo_keyword" value="{{$row->seo_keyword}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Mô tả (SEO)
                                                        </label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" name="seo_description">{{$row->seo_description}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div style="border-left: 1px solid #ccc;padding-left: 15px;">
                                                        <div class="form-group">
                                                            <label>Hình ảnh</label><div class="clearfix"></div>
                                                            <div class="fileinput fileinput-new" data-provides="fileinput" style="width: 100%;">
                                                                <div class="fileinput-new thumbnail" style="height: 150px;width: 100%">
                                                                    @if($row->image != null)
                                                                    <img src="{{asset($row->image)}}" alt="...">
                                                                    @endif
                                                                </div>
                                                                <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                                                <div>
                                                                    <span class="btn default btn-file">
                                                                        <span class="fileinput-new"> Chọn Hình </span>
                                                                        <span class="fileinput-exists"> Thay đổi </span>
                                                                        <input type="file" name="photo" />
                                                                        <input type="hidden" name="old_photo" value="{{$row->image}}" />
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label >Thuộc danh mục</label>
                                                            {!! $html_cat_product !!}
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Sản phẩm ưa thích</label>
                                                            <select class="form-control" name="sp_uathich">
                                                                <option value="0" @if($row->sp_uathich == 0) selected="selected" @endif>Ẩn</option>
                                                                <option value="1" @if($row->sp_uathich == 1) selected="selected" @endif>Hiển thị</option>
                                                            </select>
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Trạng thái:</label>
                                                            <div class="checkbox">
                                                                <label>
                                                                    <input type="checkbox" name="status" @if($row->status == 1) checked="checked" @endif>  Hiển thị
                                                                </label>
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
                                                        <hr>
                                                        <div class="">
                                                            <label>Số lượng</label>
                                                            <input type="number" class="form-control" name="stock" value="{{$row->stock}}">
                                                        </div>
                                                        <hr>
                                                        <div class="">
                                                            <label>Loại sản phẩm</label>
                                                            <select class="form-control" name="type">
                                                                <option value="1" @if($row->type == 1) selected="selected" @endif>Sản phẩm đơn</option>
                                                                <option value="2" @if($row->type == 2) selected="selected" @endif>Đa thuộc tính</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab_attibute">
                                        <div class="btn btn-success add_variant"><i class="fa fa-plus" aria-hidden="true"></i> Thêm Thuộc tính</div>
                                        <hr>
                                        <h4>Thuộc tính sản phẩm</h4>
                                        <select multiple class="form-control chosen-select" name="name_of_variant[]">
                                            @if(!empty($data_thuoctinh))
                                                @foreach($data_thuoctinh as $item_variant)
                                                    @php 
                                                        if(count($data_variant) > 0){
                                                            $split_arr = explode("|",$data_variant[0]->code_variant_key);
                                                        }else{
                                                            $split_arr = [];
                                                        }
                                                    @endphp
                                                    <option value="{{$item_variant["code"]}}" @if(in_array($item_variant["code"], $split_arr)) selected="selected" @endif>{{$item_variant["name"]}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <hr>
                                        <br>
                                        <table class="table table_variant">
                                            <thead>
                                                <tr>
                                                    <th style="width: 75px;">Sắp xếp</th>
                                                    <th>Giá trị</th>
                                                    <th>Giá bán</th>
                                                    <th>Giá trước khi giảm</th>
                                                    <th>Số lượng</th>
                                                    <th style="width: 120px;">Trạng thái</th>
                                                    <th>Hành động</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(count($data_variant) > 0)
                                                @foreach($data_variant as $key => $item)
                                                <tr>
                                                    <td><input type="number" name="sort_variant[]" class="form-control" value="{{$item->sort}}"></td>
                                                    <td>
                                                        <select multiple class="form-control chosen-select" name="value_of_variant[]">
                                                            @if(!empty($data_giatri_thuoctinh))
                                                                @php 
                                                                    $i = 0;
                                                                @endphp
                                                                @foreach($data_giatri_thuoctinh as $item_variant)
                                                                    @php 
                                                                        $split_arr_value = explode("|",$data_variant[$key]->code_variant_value);
                                                                        $i++;
                                                                    @endphp
                                                                    <option value="{{$item_variant["code"]}}" @if(in_array($item_variant["code"], $split_arr_value)) selected="selected" @endif>{{$item_variant["name"]}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_variant[]" class="form-control" placeholder="Giá bán" value="{{$item->price}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="price_before_variant[]" class="form-control" placeholder="Giá trước" value="{{$item->price_before}}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="quantity_variant[]" class="form-control" placeholder="Số lượng" value="{{$item->stock}}">
                                                    </td>
                                                    <td>
                                                        <select class="form-control" name="status_variant[]">
                                                            <option value="1" @if($item->status == 1) selected="selected" @endif>Hiển thị</option>
                                                            <option value="0" @if($item->status == 0) selected="selected" @endif>Ẩn</option>
                                                        </select>
                                                    </td>
                                                    <td><a href="#" class="delete_row">Xóa</a></td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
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
    <script src="{{asset('style/admin/selects/chosen.jquery.min.js')}}"></script>
    <script src="{{asset('style/admin/ckeditor/ckeditor.js')}}"></script>
    <script type="text/javascript">
        CKEDITOR.replace('ck-content', {
            height: 280,
            toolbar: 'Full',
            filebrowserBrowseUrl: "{{route('upload_editor')}}",
            filebrowserImageBrowseUrl: '{{route("upload_editor") . "?type=Images"}}',
            filebrowserFlashBrowseUrl: '{{route("upload_editor") . "?type=Flash"}}',
            filebrowserUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
            filebrowserImageUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}",
            filebrowserFlashUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&amp;type=Flash') }}"
        });
    </script>
    <script type="text/javascript">
        $("input[type='text'].input-title").on('keyup', function() {
            $("input[name='slug']").val(to_slug($(this).val()));
         });
    </script>
    <script>
        var html_variant = '\
            <tr>\
                <td><input type="number" name="sort_variant[]" class="form-control" value="1"></td>\
                <td>\
                    <select multiple class="form-control chosen-select"  name="value_of_variant[]">\
                        @if(!empty($data_giatri_thuoctinh))\
                            @foreach($data_giatri_thuoctinh as $item_variant)\
                                <option value="{{$item_variant["code"]}}">{{$item_variant["name"]}}</option>\
                            @endforeach\
                        @endif\
                    </select>\
                </td>\
                <td>\
                    <input type="number" name="price_variant[]" class="form-control" placeholder="Giá bán">\
                </td>\
                <td>\
                    <input type="number" name="price_before_variant[]" class="form-control" placeholder="Giá trước">\
                </td>\
                <td>\
                    <input type="number" name="quantity_variant[]" class="form-control" placeholder="Số lượng" value="0">\
                </td>\
                <td>\
                    <select class="form-control" name="status_variant[]">\
                        <option value="1">Hiển thị</option>\
                        <option value="0">Ẩn</option>\
                    </select>\
                </td>\
                <td><a href="#" class="delete_row">Xóa</a></td>\
            </tr>';
        $(document).on("click",".add_variant", function(){
            // html_variant = $(".html_variant").html();   
            // console.log(html_variant);
            $(".table_variant tbody").append(html_variant); 
            
            $(".chosen-select").chosen({
                no_results_text: "Oops, nothing found!"
            }) 
        })
        $(document).on("click",".delete_row", function(){
            $(this).closest("tr").remove();
            return false;
        })
    </script>
    <script>
        $(".chosen-select").chosen({
          no_results_text: "Oops, nothing found!"
        })
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--product').addClass('active open');
        $('.active--danhsachsanpham').addClass('active open');
    </script>
@endsection