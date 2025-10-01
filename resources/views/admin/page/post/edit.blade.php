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
                    <a href="{{route('admin.post.index')}}">Danh sách bài viết</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Sửa bài viết</span>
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
        <h3 class="page-title">Sửa bài viết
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
                                                        <label class="col-md-2 control-label">Mô tả ngắn
                                                        </label>
                                                        <div class="col-md-10">
                                                            <textarea name="ck-description" class="form-control" rows="5">{{$row->description}}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label"><p>Nội dung</p></label>
                                                        <div class="col-md-12">
                                                            <textarea name="ck-content">{{$row->content}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div style="border-left: 1px solid #ccc;padding-left: 15px;">
                                                        <div class="">
                                                            <div class="col-md-10">
                                                                <div class="form-group">
                                                                    <label>Hình ảnh</label><div class="clearfix"></div>
                                                                    <div class="fileinput fileinput-new" data-provides="fileinput" style="width: 100%;">
                                                                        <div class="fileinput-new thumbnail" style="height: 150px;width: 100%">
                                                                            @if($row->photo != null)
                                                                            <img src="{{asset($row->photo)}}" alt="...">
                                                                            @endif
                                                                        </div>
                                                                        <div class="fileinput-preview fileinput-exists thumbnail" style="max-width: 200px; max-height: 150px;"> </div>
                                                                        <div>
                                                                            <span class="btn default btn-file">
                                                                                <span class="fileinput-new"> Chọn Hình </span>
                                                                                <span class="fileinput-exists"> Thay đổi </span>
                                                                                <input type="file" name="photo" />
                                                                                <input type="hidden" name="old_photo" value="{{$row->photo}}" />
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Thuộc danh mục</label>
                                                            <div class="">
                                                                {!!$html_cat_post!!}
                                                            </div>
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Ngôn ngữ</label>
                                                            <div class="">
                                                                <select class="form-control" name="lang">
                                                                    <option value="vi" @if($row->lang == NULL || $row->lang == "vi") selected="selected" @endif>Tiếng Việt</option>
                                                                    <option value="en" @if($row->lang == "en") selected="selected" @endif>Tiếng Anh</option>
                                                                    <option value="zh-Hans" @if($row->lang == "zh-Hans") selected="selected" @endif>Tiếng Trung</option>
                                                                </select>
                                                            </div>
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
                                                            <label>Keyword</label>
                                                            <input type="text" class="form-control" name="keyword" value="{{$row->keyword}}">
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Meta Description</label>
                                                            <textarea name="meta-description" class="form-control" rows="5">{{$row->meta_description}}</textarea>
                                                        </div>
                                                        <p></p>
                                                        <div class="">
                                                            <label>Source</label>
                                                            <input type="text" class="form-control" name="source" value="{{$row->source}}">
                                                        </div>
                                                        <p></p>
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
        $('.active--baiviet').addClass('active open');
        $('.active--danhsachbaiviet').addClass('active open');
    </script>
@endsection