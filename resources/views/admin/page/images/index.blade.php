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
                    <span>Danh sách hình ảnh</span>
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
        <h3 class="page-title"> Danh sách hình ảnh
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
                                        <button id="sample_editable_1_new" class="btn sbold green"> Thêm mới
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
                                        <option value="">--Trạng thái--</option>
                                        <option value="1" @if($get_status == '1') selected="selected" @endif>Hiển thị</option>
                                        <option value="0" @if($get_status == '0') selected="selected" @endif>Ẩn</option>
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
                                <th style="width: 100px;text-align: center;">Sắp xếp</th>
                                <th>Hình ảnh</th>
                                <th>Tên</th>
                                <th>Loại</th>
                                <th style="width: 100px;text-align: center;">Trạng thái</th>
                                <th style="width: 150px;text-align: center;">Hành động</th>
                            </thead>
                            <tbody>
                                @if(!empty($data))
                                @foreach($data as $item)
                                <tr>
                                    <td><input style="width:50px;" type="number" value="{{$item['sort']}}" class="input-sort" data-id="{{$item['id']}}" data-url="{{route($route_update_sort_ajax,['id'=>$item['id']])}}"></td>
                                    <td><img src="{{asset($item['photo'])}}" style="width: 200px;"></td>
                                    <td>{{$item['title']}}</td>
                                    <td>
                                        @php
                                            switch ($item['type']) {
                                                case 'banner-slider':
                                                    echo '<span class="badge badge-primary">Banner Slider</span>';
                                                    break;
                                                case 'video-clip':
                                                    echo '<span class="badge badge-danger">Video Clip</span>';
                                                    break;
                                                default:
                                                    # code...
                                                    break;
                                            }
                                        @endphp
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="checkbox checkbox-format">
                                            <label style="margin:0">
                                                <input type="checkbox" class="click-status click-status-{{$item['id']}}" data-url="{{route($route_update_status_ajax,['id'=>$item['id']])}}"  @if($item['status'] == 1) checked="checked" @endif>
                                            </label>
                                        </div>
                                    </td>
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
        $(document).on('click', '.click-delete', function(){
            $('#modal-delete').modal('show');
            url = $(this).data('href');
            $('.url-delete').attr('href',url);
        })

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