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
                        <a href="{{route('admin.meta.index')}}">Danh sách meta trang</a>
                        <i class="fa fa-circle"></i>
                    </li>
                    <li>
                        <span>Sửa meta trang</span>
                    </li>
                </ul>
                <div class="page-toolbar">
                    <div id="dashboard-report-range" class="pull-right tooltips btn btn-sm" data-container="body"
                         data-placement="bottom" data-original-title="Change dashboard date range">
                        <i class="icon-calendar"></i>&nbsp;
                        <span class="thin uppercase hidden-xs"></span>&nbsp;
                        <i class="fa fa-angle-down"></i>
                    </div>
                </div>
            </div>
            <!-- END PAGE BAR -->
            <!-- BEGIN PAGE TITLE-->
            <h3 class="page-title">Sửa meta {{ $meta->meta_name }}
                <small></small>
            </h3>
            <!-- END PAGE TITLE-->
            <!-- END PAGE HEADER-->
            <!-- BEGIN DASHBOARD STATS 1-->
            <div class="row">
                <div class="col-md-12">
                    @include('admin.page.general.alert-status')
                    <form method="POST" action="{{route('admin.meta.update',['id'=>$meta->id])}}"
                          class="form-horizontal">
                        @csrf
                        <input type="hidden" name="id" value="{{$meta->id}}">
                        <div class="portlet">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-shopping-cart"></i>Chỉnh sửa
                                </div>
                                <div class="actions btn-set">
                                    <button class="btn btn-success">
                                        <i class="fa fa-check"></i> Lưu
                                    </button>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="tabbable-bordered">
                                    <div class="form-body">
                                        <div class="form-group">
                                                <label class="col-md-2 control-label">Meta keywords</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="meta_keywords" value="{{$meta->meta_keywords}}">
                                                </div>
                                            </div>
                                        <div class="form-group">
                                            <label class="col-md-2 control-label">Meta Description</label>
                                            <div class="col-md-10">
                                                <textarea style="width: 100%" rows="8" name="meta_description" >{{$meta->meta_description}}</textarea>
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
   
    {{-- Avtive --}}
    <script>
        $('.active--meta').addClass('active open');
    </script>
@endsection