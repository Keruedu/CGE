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
                    <a href="{{route('admin.user.index')}}">Danh sách user</a>
                    <i class="fa fa-circle"></i>
                </li>
                <li>
                    <span>Sửa user</span>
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
        <h3 class="page-title">Sửa user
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
                                        <div class="form-group">
                                                <label class="col-md-2 control-label">Họ tên
                                                    <span class="required"> * </span>
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" name="name" value="{{$row->name}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Email
                                                    <span class="required"> * </span>
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="email" value="{{$row->email}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Điện thoại
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="phone" value="{{$row->phone}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Địa chỉ
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="address" value="{{$row->address}}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Mật khẩu
                                                    <span class="required"> * </span>
                                                    <small style="color:red">(Để trống nếu không đổi mật khẩu)</small>
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="password" class="form-control" name="password" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Nhập lại mật khẩu
                                                    <span class="required"> * </span>
                                                </label>
                                                <div class="col-sm-10">
                                                    <input type="password" class="form-control" name="re-password">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Kích hoạt
                                                </label>
                                                <div class="col-sm-10">
                                                    <input type="checkbox" name="status" @if($row->status == 1) checked="checked" @endif>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label"><b class="text-danger" style="font-size: 13px;">Cộng tiền vào tài khoản</b>
                                                </label>
                                                <div class="col-md-10">
                                                    <input type="number" class="form-control" name="balance" value="0">
                                                    <small>Số dư hiện tại: <b>{{number_format($row->balance)}} đ</b></small>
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
        $('.active--user').addClass('active open');
        $('.active--danhsachuser').addClass('active open');
    </script>
@endsection