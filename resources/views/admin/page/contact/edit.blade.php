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
                    <a href="{{route('admin.contact.index')}}">Danh sách liên hệ</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Sửa liên hệ</span>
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
        <h3 class="page-title">Sửa liên hệ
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
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Thời gian
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="" value="{{$row->created_at}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Họ tên
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="fullname" value="{{$row->fullname}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Email
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="email" value="{{$row->email}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Điện thoại
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="phone" value="{{$row->phone}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Nội dung
                                                </label>
                                                <div class="col-md-10">
                                                    <textarea name="ck-content">{{$row->content}}</textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Nội dung chi tiết
                                                </label>
                                                <div class="col-md-10">
                                                    {!!$row->info_full!!}
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Trạng thái
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="checkbox" name="status" @if($row->status == 1) checked="checked" @endif> 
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
        $('.active--contact').addClass('active open');
    </script>
@endsection