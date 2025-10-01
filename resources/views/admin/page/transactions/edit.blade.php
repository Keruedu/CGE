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
                    <span>Chi tiết giao dịch</span>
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
        <h3 class="page-title">Chi tiết giao dịch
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
                                                <label class="col-md-2 control-label">Trạng thái xử lý</label>
                                                <div class="col-md-10">
                                                    <select name="proccess" class="form-control" >
                                                        <option value="1" @if($row->proccess == 1) selected="selected" @endif>Thành công</option>
                                                        <option value="2" @if($row->proccess == 2) selected="selected" @endif>Đang xử lý</option>
                                                        <option value="3" @if($row->proccess == 3) selected="selected" @endif>Thất bại</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Số tiền</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control input-title" value="{{number_format($row->value)}} đ" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Loại giao dịch</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{$row->content}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Mô tả</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{$row->description}}">
                                                </div>
                                            </div>
                                            @if($row->status == 3)
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Giao diện đã mua</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="id: {{$row->id_theme}}" readonly="readonly">
                                                </div>
                                            </div>
                                            @endif
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Loại giao dịch</label>
                                                <div class="col-md-10">
                                                    @php
                                                    $type_trans = "";
                                                    if($row->status == 1) $type_trans = "Nạp tiền";
                                                    if($row->status == 2) $type_trans = "Rút tiền";
                                                    if($row->status == 3) $type_trans = "Mua theme";
                                                    @endphp
                                                    <input type="text" class="form-control" value="{{$type_trans}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">User</label>
                                                <div class="col-md-10">
                                                    @php
                                                    $user = '';
                                                    if($row->id_user == 0){
                                                        $user = 'Admin';
                                                    }else{
                                                        $row_user = \App\Models\User::where('id', $row->id_user)->first();
                                                        if(!empty($row_user)){
                                                            $user = $row_user->email;
                                                        }else{
                                                            $user = '-';
                                                        }
                                                    }
                                                    @endphp
                                                    <input type="text" class="form-control" value="{{$user}}" readonly="readonly">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Ghi chú</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" value="{{$row->note}}" name="note">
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