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
                    <span>Danh sách đơn hàng</span>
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
        <h3 class="page-title"> Danh sách đơn hàng
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        <div class="row">
            <div class="col-md-12">
                @include('admin.page.general.alert-status')
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="portlet light bordered">
                    <div class="portlet-body">
                        <div class="table-toolbar">
                            <div class="row">
                                <form action="{{route($route_index)}}" method="GET">
                                    <div class="col-md-3">
                                        @php 
                                            $get_status = isset($_GET['status']) ? $_GET['status'] : ''; 
                                        @endphp
                                        <div class="form-group">
                                            <label class="label-control">Trạng thái</label>
                                            <select class="form-control" name="status">
                                                <option value="">--Trạng thái--</option>
                                                <option value="1" @if($get_status == '1') selected="selected" @endif>Chưa xử lý</option>
                                                <option value="2" @if($get_status == '2') selected="selected" @endif>Đang xử lý</option>
                                                <option value="3" @if($get_status == '3') selected="selected" @endif>Đã xử lý</option>
                                                <option value="4" @if($get_status == '4') selected="selected" @endif>Hủy</option>
                                            </select>
                                        </div>
                                    </div>
                                    @php    
                                        $get_from = isset($_GET['from']) ? $_GET['from'] : ''; 
                                        $get_to = isset($_GET['to']) ? $_GET['to'] : ''; 
                                    @endphp
                                    <div class="col-md-6">
                                        <label class="label-control">Thời gian</label>
                                        <div class="input-group input-large date-picker input-daterange" data-date="2020-05-17" data-date-format="yyyy-mm-dd">
                                            <input type="text" class="form-control" name="from" value="{{$get_from}}" autocomplete="off">
                                            <span class="input-group-addon"> Đến </span>
                                            <input type="text" class="form-control" name="to" value="{{$get_to}}" autocomplete="off"> 
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="label-control">&nbsp;</label>
                                            <input type="submit" class="form-control btn btn-success" value="Lọc nội dung">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <table class="dataTable table table-striped table-no-bordered " id="example" style="width:100%">
                            <thead class="text-primary">
                                <th class="hidden">ID</th>
                                <th style="width: 100px;text-align: center;">Thời gian</th>
                                <th style="width: 150px;text-align: center;">Mã hóa đơn</th>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Điện thoại</th>
                                <th style="width: 100px;text-align: center;">Tổng cộng</th>
                                <th style="width: 100px;text-align: center;">Trạng thái</th>
                                <th style="width: 150px;text-align: center;">Hành động</th>
                            </thead>
                            <tbody>
                                @if(!empty($data_bill))
                                @foreach($data_bill as $item)
                                <tr class="row-{{$item['id']}}">
                                    <td class="hidden">{{$item['id']}}</td>
                                    <td>{{date('Y-m-d H:i:s', strtotime($item['created_at']))}}</td>
                                    <td>{{$item['code']}}</td>
                                    <td>{{$item['fullname']}}</td>
                                    <td>{{$item['email']}}</td>
                                    <td>{{$item['phone']}}</td>
                                    <td>{{number_format($item['total'])}}</td>
                                    <td style="text-align: center;">
                                        @if($item['status'] == 1)
                                            <button class="btn btn-danger btn-sm">
                                                Chưa xử lý
                                            </button>
                                        @elseif($item['status'] == 2)
                                            <button class="btn btn-warning btn-sm">
                                                Đang xử lý
                                            </button>
                                        @elseif($item['status'] == 3)
                                            <button class="btn btn-success btn-sm">
                                                Đã xử lý
                                            </button>
                                        @elseif($item['status'] == 4)
                                            <button class="btn btn-default btn-sm">
                                                Hủy
                                            </button>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{route($route_edit,['id'=>$item['id']])}}" class="btn btn-simple btn-info btn-icon" title="Sửa"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                            <a href="#" onclick="action_delete('{{route($route_delete,['id'=>$item['id']])}}');return false;" class="btn btn-simple btn-danger btn-icon" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- END EXAMPLE TABLE PORTLET-->
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- END CONTENT BODY -->
</div>
@include('admin.page.general.modal')
@endsection
@section('script')
    <script src="{{asset('style/admin/assets/global/plugins/bootstrap-daterangepicker/daterangepicker.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('style/admin/assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('style/admin/assets/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('style/admin/assets/global/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js')}}" type="text/javascript"></script>
    <script>
        function action_delete(url){
            $('#modal-delete').modal('show');
            $('.url-delete').attr('href',url);
        }
    </script>
     <script type="text/javascript">
        $(document).ready(function() {
            $('#example').DataTable( {
                "order": [[ 0, "desc" ]]
            });
        });
    </script>
    {{-- Avtive --}}
    <script>
        $('.active--donhang').addClass('active open');
    </script>
@endsection