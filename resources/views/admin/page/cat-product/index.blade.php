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
                    <span>Danh mục sản phẩm</span>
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
        <h3 class="page-title"> Danh mục sản phẩm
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
                        <table class="dataTable table table-striped table-no-bordered " id="example" style="width:100%">
                            <thead>
                                <th style="width: 100px;text-align: center;">Sắp xếp</th>
                                <th>Tên</th>
                                <th style="width: 100px;text-align: center;">Trạng thái</th>
                                <th style="width: 100px;text-align: center;">Hiện Trang chủ</th>
                                <th style="width: 150px;text-align: center;">Hành động</th>
                            </thead>
                            <tbody>
                                {!! $table_html !!}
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
    {{-- Avtive --}}
    <script>
        $('.active--product').addClass('active open');
        $('.active--danhmucsanpham').addClass('active open');
    </script>
@endsection