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
                    <a href="{{route('admin.cat-product.index')}}">Danh mục sản phẩm</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Sửa danh mục sản phẩm</span>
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
        <h3 class="page-title">Sửa danh mục sản phẩm
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <form method="POST" action="{{route($route_update, ['id'=>$get_detail->id])}}" class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$get_detail->id}}">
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
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Tiêu đề
                                                                <span class="required"> * </span>
                                                            </label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control input-title" name="title" value="{{$get_detail->title}}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Slug
                                                                <span class="required"> * </span>
                                                            </label>
                                                            <div class="col-md-10">
                                                                <input type="text" class="form-control" name="slug" value="{{$get_detail->slug}}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Mô tả ngắn
                                                            </label>
                                                            <div class="col-md-10">
                                                                <textarea name="ck-description" class="form-control" rows="5">{{$get_detail->description}}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-md-2 control-label">Nội dung
                                                            </label>
                                                            <div class="col-md-10">
                                                                <textarea name="ck-content">{{$get_detail->content}}</textarea>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div style="border-left: 1px solid #ccc;padding-left: 15px;">
                                                            <div class="">
                                                                <label>Hình ảnh</label><div class="clearfix"></div>
                                                                <div class="fileinput fileinput-new" data-provides="fileinput" style="width: 100%;">
                                                                    <div class="fileinput-new thumbnail" style="height: 150px;width: 100%">
                                                                        @if($get_detail->photo != null)
                                                                        <img src="{{asset($get_detail->photo)}}" alt="...">
                                                                        @endif
                                                                    </div>
                                                                    <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                                                    <div>
                                                                        <span class="btn default btn-file">
                                                                            <span class="fileinput-new"> Chọn Hình </span>
                                                                            <span class="fileinput-exists"> Thay đổi </span>
                                                                            <input type="file" name="photo" />
                                                                            <input type="hidden" name="old_photo" value="{{$get_detail->photo}}" />
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p></p>
                                                            <div class="">
                                                                <label>Sắp xếp</label>
                                                                <input type="number" class="form-control" id="sort" min="0" name="sort" value="{{$get_detail->sort}}">
                                                            </div>
                                                            <p></p>
                                                            <div class="">
                                                                <label class="">Parent</label>
                                                                <div class="">
                                                                    <select class="form-control" name="parent">
                                                                        <option value="0">Parent</option>
                                                                        @if($count_child == 0)
                                                                        @if(!empty($get_data))
                                                                        @foreach($get_data as $item)
                                                                        <option value="{{$item->id}}" @if($item->id == $get_detail->parent) selected="selected" @endif>{{$item->title}}</option>
                                                                        @endforeach
                                                                        @endif
                                                                        @endif
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <p></p>
                                                            <div class="">
                                                                <label>Sản phẩm ưa thích</label>
                                                                <select class="form-control" name="status_home">
                                                                    <option value="0" @if($get_detail->status_home == 0) selected="selected" @endif>Ẩn</option>
                                                                    <option value="1" @if($get_detail->status_home == 1) selected="selected" @endif>Hiển thị</option>
                                                                </select>
                                                            </div>
                                                            <p></p>
                                                            <div class="">
                                                                <label>Trạng thái:</label>
                                                                <div class="checkbox">
                                                                    <label>
                                                                        <input type="checkbox" name="status" @if($get_detail->status == 1) checked="checked" @endif>  Hiển thị
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <p></p>
                                                            <div class="">
                                                                <label>Meta Keyword</label>
                                                                <input type="text" class="form-control" name="keyword" value="{{$get_detail->keyword}}">
                                                            </div>
                                                            <p></p>
                                                            <div class="">
                                                                <label>Meta Description</label>
                                                                <textarea name="meta-description" class="form-control" rows="5">{{$get_detail->meta_description}}</textarea>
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
    {{-- Avtive --}}
    <script>
        $('.active--product').addClass('active open');
        $('.active--danhmucsanpham').addClass('active open');
    </script>
@endsection