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
                    <span>Thêm sản phẩm</span>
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
        <h3 class="page-title">Thêm sản phẩm
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <form method="POST" action="{{route($route_store)}}" class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <div class="portlet">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-shopping-cart"></i>Thêm mới </div>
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
                                                        <label class="col-md-2 control-label">Tiêu đề
                                                            <span class="required"> * </span>
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control input-title" name="title" value="{{old('title')}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Slug
                                                            <span class="required"> * </span>
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" name="slug" value="{{old('slug')}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Mô tả
                                                        </label>
                                                        <div class="col-md-10">
                                                           <textarea name="ck-description" class="form-control" rows="5">{{old('description')}}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Nội dung
                                                        </label>
                                                        <div class="col-md-10">
                                                           <textarea name="ck-content">{{old('ck-content')}}</textarea>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Tiêu đề (SEO)
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" name="seo_title" value="{{old('seo_title')}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Keywork (SEO)
                                                        </label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" name="seo_keyword" value="{{old('seo_keyword')}}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Mô tả (SEO)
                                                        </label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" name="seo_description">{{old('seo_description')}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div style="border-left: 1px solid #ccc;padding-left: 15px;">
                                                        <div class="">
                                                            <label>Hình ảnh</label><div class="clearfix"></div>
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-new thumbnail">
                                                                    <img src="{{asset('style/admin/img/image_placeholder.jpg')}}" alt="..."> 
                                                                </div>
                                                                <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                                                <div>
                                                                    <span class="btn default btn-file">
                                                                        <span class="fileinput-new"> Chọn Hình </span>
                                                                        <span class="fileinput-exists"> Thay đổi </span>
                                                                        <input type="file" name="photo" />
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
                                                            <label>Trạng thái</label>
                                                            <div class="checkbox">
                                                                <label><input type="checkbox" name="status" checked="checked"> Hiển thị</label>
                                                            </div>
                                                        </div>
                                                        <p></p>
                                                        
                                                        <div class="">
                                                            <label>Giá bán</label>
                                                            <input type="number" class="form-control" name="price" value="{{old('price')}}">
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Giá trước khi giảm</label>
                                                            <input type="number" class="form-control" name="price_before" value="{{old('price_before')}}">
                                                        </div>
                                                        <hr>
                                                        <div class="">
                                                            <label>Số lượng</label>
                                                            <input type="number" class="form-control" name="stock" value="{{old('stock')}}">
                                                        </div>
                                                        <hr>
                                                        <div class="">
                                                            <label>Sản phẩm ưa thích</label>
                                                            <select class="form-control" name="sp_uathich">
                                                                <option value="0">Ẩn</option>
                                                                <option value="1">Hiển thị</option>
                                                            </select>
                                                        </div>
                                                        <hr>
                                                        <div class="">
                                                            <label>Loại sản phẩm</label>
                                                            <select class="form-control" name="type">
                                                                <option value="1">Sản phẩm đơn</option>
                                                                <option value="2">Đa thuộc tính</option>
                                                            </select>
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
    <script src="{{asset('style/admin/ckeditor/ckeditor.js')}}"></script>
    <script type="text/javascript">
        // CKEDITOR.replace('ck-description', {
        //     height: 280,
        //     toolbar: 'Full',
        //     filebrowserBrowseUrl: "{{route('upload_editor')}}",
        //     filebrowserImageBrowseUrl: '{{route("upload_editor") . "?type=Images"}}',
        //     filebrowserFlashBrowseUrl: '{{route("upload_editor") . "?type=Flash"}}',
        //     filebrowserUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
        //     filebrowserImageUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}",
        //     filebrowserFlashUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&amp;type=Flash') }}"
        // });
        // CKEDITOR.replace('ck-short_content', {
        //     height: 280,
        //     toolbar: 'Full',
        //     filebrowserBrowseUrl: "{{route('upload_editor')}}",
        //     filebrowserImageBrowseUrl: '{{route("upload_editor") . "?type=Images"}}',
        //     filebrowserFlashBrowseUrl: '{{route("upload_editor") . "?type=Flash"}}',
        //     filebrowserUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files') }}",
        //     filebrowserImageUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images') }}",
        //     filebrowserFlashUploadUrl: "{{ asset('style/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&amp;type=Flash') }}"
        // });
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
        $(document).on('click', 'a.action-delete-garelly', function(){
            $(this).closest('.item-garelly').remove('.item-garelly');
            return false;
        })
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--product').addClass('active open');
        $('.active--themsanpham').addClass('active open');
    </script>
@endsection