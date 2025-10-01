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
                    <span>Danh sách menu</span>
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
        <h3 class="page-title"> Danh sách menu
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
                        <table class="table">
                            <thead class="text-primary">
                                <th style="width: 100px;text-align: center;">Sắp xếp</th>
                                <th>Tên</th>
                                <th style="width: 100px;text-align: center;">Trạng thái</th>
                                <th style="width: 150px;text-align: center;">Hành động</th>
                            </thead>
                            <tbody>
                                @if(!empty($array_html_menu))
                                    @foreach($array_html_menu as $item)
                                        <tr>
                                            <td><input style="width:50px;" type="number" value="{{$item['sort']}}" class="input-sort" data-id="{{$item['id']}}" data-url="{{route($route_update_sort_ajax,['id'=>$item['id']])}}"></td>
                                            <td>{{$item['name']}}</td>
                                            <td style="text-align: center;">
                                                <div class="checkbox checkbox-format">
                                                    <label style="margin:0">
                                                        <input type="checkbox" class="click-status click-status-{{$item['id']}}" data-url="{{route($route_update_status_ajax,['id'=>$item['id']])}}" @if($item['status'] == 1) checked="checked" @endif>
                                                    </label>
                                                </div>
                                            </td>
                                            <td class='text-center'>
                                                <a href="{{route($route_edit,['id'=>$item['id']])}}" class="btn btn-simple btn-info btn-icon"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                <a onclick='action_delete("{{route($route_delete,['id'=>$item['id']])}}");return false;' class="click-delete btn btn-simple btn-danger btn-icon"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                            </td>
                                        </tr>
                                        @if(!empty($item['child']))
                                            @foreach($item['child'] as $item_1)
                                                <tr>
                                                    <td><input style="width:50px;" type="number" value="{{$item_1['sort']}}" class="input-sort" data-id="{{$item_1['id']}}" data-url="{{route($route_update_sort_ajax,['id'=>$item_1['id']])}}"></td>
                                                    <td>|-- {{$item_1['name']}}</td>
                                                    <td style="text-align: center;">
                                                        <div class="checkbox checkbox-format">
                                                            <label style="margin:0">
                                                                <input type="checkbox" class="click-status click-status-{{$item_1['id']}}" data-url="{{route($route_update_status_ajax,['id'=>$item_1['id']])}}" @if($item_1['status'] == 1) checked="checked" @endif>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td class='text-center'>
                                                        <a href="{{route($route_edit,['id'=>$item_1['id']])}}" class="btn btn-simple btn-info btn-icon"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                        <a onclick='action_delete("{{route($route_delete,['id'=>$item_1['id']])}}");return false;' class="click-delete btn btn-simple btn-danger btn-icon"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                                    </td>
                                                </tr>
                                                @if(!empty($item_1['child']))
                                                    @foreach($item_1['child'] as $item_2)
                                                        <tr>
                                                            <td><input style="width:50px;" type="number" value="{{$item_2['sort']}}" class="input-sort" data-id="{{$item_2['id']}}" data-url="{{route($route_update_sort_ajax,['id'=>$item_2['id']])}}"></td>
                                                            <td>|--|-- {{$item_2['name']}}</td>
                                                            <td style="text-align: center;">
                                                                <div class="checkbox checkbox-format">
                                                                    <label style="margin:0">
                                                                        <input type="checkbox" class="click-status click-status-{{$item_2['id']}}" data-url="{{route($route_update_status_ajax,['id'=>$item_2['id']])}}" @if($item_2['status'] == 1) checked="checked" @endif>
                                                                    </label>
                                                                </div>
                                                            </td>
                                                            <td class='text-center'>
                                                                <a href="{{route($route_edit,['id'=>$item_2['id']])}}" class="btn btn-simple btn-info btn-icon"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                                                                <a onclick='action_delete("{{route($route_delete,['id'=>$item_2['id']])}}");return false;' class="click-delete btn btn-simple btn-danger btn-icon"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        @endif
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
    <script>
        function action_delete(url){
            $('#modal-delete').modal('show');
            $('.url-delete').attr('href',url);
        }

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
    {{-- Avtive --}}
    <script>
        $('.active--menu').addClass('active open');
    </script>
@endsection