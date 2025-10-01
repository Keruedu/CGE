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
                    <span>Danh sách Giao dịch</span>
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
        <h3 class="page-title"> Danh sách Giao dịch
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
                                <div class="col-md-6">
                                    <div class="btn-group">
                                        <a href="{{route($route_create)}}">
                                        <button id="sample_editable_1_new" class="btn sbold green"> Tạo giao dịch (Nạp tiền)
                                            <i class="fa fa-plus"></i>
                                        </button>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <form action="{{route($route_index)}}" method="GET">
                                <div class="col-md-3">
                                    @php 
                                        $get_status = isset($_GET['status']) ? $_GET['status'] : ''; 
                                    @endphp
                                    <select class="form-control" name="status">
                                        <option value="">--Loại giao dịch--</option>
                                        <option value="1" @if($get_status == '1') selected="selected" @endif>Nạp tiền</option>
                                        <option value="2" @if($get_status == '2') selected="selected" @endif>Rút tiền</option>
                                        <option value="3" @if($get_status == '3') selected="selected" @endif>Mua Theme</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    @php 
                                        $get_status = isset($_GET['proccess']) ? $_GET['proccess'] : ''; 
                                    @endphp
                                    <select class="form-control" name="proccess">
                                        <option value="">--Trạng thái--</option>
                                        <option value="1" @if($get_status == '1') selected="selected" @endif>Thành công</option>
                                        <option value="2" @if($get_status == '2') selected="selected" @endif>Đang xử lý</option>
                                        <option value="3" @if($get_status == '3') selected="selected" @endif>Thất bại</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-success">Lọc nội dung</button>
                                </div>
                            </form>
                        </div>
                        <p></p>
                        <table class="dataTable table table-striped table-no-bordered " id="example" style="width:100%">
                            <thead>
                                <th>#</th>
                                <th>Số tiền</th>
                                <th>Nội dung</th>
                                {{-- <th>Mô tả</th>
                                <th>Theme mua</th> --}}
                                <th>User</th>
                                <th>Mô tả</th>
                                <th>Ghi chú</th>
                                <th style="width: 100px;text-align: center;">Loại giao dịch</th>
                                <th style="width: 150px;text-align: center;">Xử lý</th>
                                <th style="width: 150px;text-align: center;">Hành động</th>
                            </thead>
                            <tbody>
                                @if(!empty($data))
                                @foreach($data as $item)
                                @php
                                    $user_type_transactions = '';
                                    if($item['status'] == 1) $user_type_transactions = "Nạp tiền";
                                    if($item['status'] == 2) $user_type_transactions = "Rút tiền";
                                    if($item['status'] == 3) $user_type_transactions = "Mua Theme";

                                    $user_status_transactions = '';
                                    if($item['proccess'] == 1) $user_status_transactions = "Thành công";
                                    if($item['proccess'] == 2) $user_status_transactions = "Đang xử lý";
                                    if($item['proccess'] == 3) $user_status_transactions = "Thất bại";

                                    $user = '';
                                    if($item['id_user'] == 0){
                                        $user = 'Admin';
                                    }else{
                                        $row_user = \App\Models\User::where('id', $item['id_user'])->first();
                                        if(!empty($row_user)){
                                            $user = $row_user->email;
                                        }else{
                                            $user = '-';
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td>{{$item['id']}}</td>
                                    <td>{{number_format($item['value'])}}</td>
                                    <td>{{$item['content']}}</td>
                                    {{-- <td>{{$item['description']}}</td>
                                    <td>{{$item['id_theme']}}</td> --}}
                                    <td>{{$user}}</td>
                                    <td>{{$item['description']}}</td>
                                    <td>{{$item['note']}}</td>
                                    <td>{{$user_type_transactions}}</td>
                                    <td>{{$user_status_transactions}}</td>

                                    <td class="text-right">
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
    <script type="text/javascript">
        $(document).on('click','.click-status',function(){
            this_url = $(this).data('url');
            $.ajax({
                url: this_url,
                type: "POST",
                dataType: 'html',
                data: "_token={{ csrf_token() }}",
                success: function(data){
                    result = jQuery.parseJSON(data); 
                }
            });
        })
    </script>
    <script>
        $(document).on('input', '.input-sort', function(){
            this_url = $(this).data('url');
            this_sort = $(this).val();
            $.ajax({
                url: this_url,
                type: "POST",
                dataType: 'html',
                data: {_token:'{{ csrf_token() }}',sort:this_sort},
                success: function(data){
                    result = jQuery.parseJSON(data); 
                    if(result.status == 'true'){
                        
                    }else{
                        
                    }
                }
            });
        })
    </script>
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
        $('.active--images').addClass('active open');
    </script>
@endsection