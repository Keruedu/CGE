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
                    <a href="{{route('admin.transactions.index')}}">Danh sách Giao dịch</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Thêm Giao dịch nạp tiền</span>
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
        <h3 class="page-title">Thêm Giao dịch nạp tiền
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
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Trạng thái xử lý</label>
                                                <div class="col-md-10">
                                                    <select name="proccess" class="form-control" >
                                                        <option value="1">Thành công</option>
                                                        <option value="2" selected="selected">Đang xử lý</option>
                                                        <option value="3">Thất bại</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Số tiền</label>
                                                <div class="col-md-10">
                                                    <input type="number" class="form-control input-title" value="{{old('value')}}" name="value">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Loại giao dịch</label>
                                                <div class="col-md-10">
                                                    <select class="form-control" name="content">
                                                        <option value="Nạp qua Vietcombank">Nạp qua Vietcombank</option>
                                                        <option value="Nạp qua Momo">Nạp qua Momo</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Mô tả</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{old('description')}}" name="description">
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Loại giao dịch</label>
                                                <div class="col-md-10">
                                                    <input type="hidden" name="status" value="1">
                                                    <input type="text" class="form-control" value="Nạp tiền" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Nạp cho user (Nhập Email)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{old('email_user')}}" name="email_user">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Ghi chú</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{old('note')}}" name="note">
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
    {{-- Avtive --}}
    <script>
        $('.active--transactions').addClass('active open');
    </script>
@endsection