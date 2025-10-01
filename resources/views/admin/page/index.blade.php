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
                    <span>Dashboard</span>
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
        <h3 class="page-title"> Dashboard
            <small></small>
        </h3>
        <!-- END PAGE TITLE-->
        <!-- END PAGE HEADER-->
        <!-- BEGIN DASHBOARD STATS 1-->
        {{-- blue|red|green|purple --}}
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat blue">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$invoice_not_process}}</span>
                        </div>
                        <div class="desc"> Đơn hàng chưa xử lý </div>
                    </div>
                    <a class="more" href="{{route('admin.cart-product.index')}}"> Quản lý đơn hàng
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat red">
                    <div class="visual">
                        <i class="fa fa-bar-chart-o"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$invoice_processing}}</span>
                        </div>
                        <div class="desc"> Đơn hàng đang xử lý </div>
                    </div>
                    <a class="more" href="{{route('admin.cart-product.index')}}"> Quản lý  đơn hàng
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat purple">
                    <div class="visual">
                        <i class="fa fa-globe"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$invoice_total}}</span>
                        </div>
                        <div class="desc"> Tổng đơn hàng </div>
                    </div>
                    <a class="more" href="{{route('admin.cart-product.index')}}"> Quản lý đơn hàng
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat blue">
                    <div class="visual">
                        <i class="fa fa-comments"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$product_total}}</span>
                        </div>
                        <div class="desc"> Sản phẩm </div>
                    </div>
                    <a class="more" href="{{route('admin.product.index')}}"> Quản lý sản phẩm
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat red">
                    <div class="visual">
                        <i class="fa fa-bar-chart-o"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$post_total}}</span>
                        </div>
                        <div class="desc"> Bài viết </div>
                    </div>
                    <a class="more" href="{{route('admin.post.index')}}"> Quản lý bài viết
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat green">
                    <div class="visual">
                        <i class="fa fa-shopping-cart"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$page_static_total}}</span>
                        </div>
                        <div class="desc"> Trang tĩnh </div>
                    </div>
                    <a class="more" href="{{route('admin.page.index')}}"> Quản lý trang tĩnh
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat green">
                    <div class="visual">
                        <i class="fa fa-shopping-cart"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$contact_not_process}}</span>
                        </div>
                        <div class="desc"> Liên hệ chưa xử lý </div>
                    </div>
                    <a class="more" href="{{route('admin.contact.index')}}"> Quản lý liên hệ
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="dashboard-stat purple">
                    <div class="visual">
                        <i class="fa fa-globe"></i>
                    </div>
                    <div class="details">
                        <div class="number">
                            <span>{{$contact_total}}</span>
                        </div>
                        <div class="desc"> Tổng liên hệ </div>
                    </div>
                    <a class="more" href="{{route('admin.contact.index')}}"> Quản lý liên hệ
                        <i class="m-icon-swapright m-icon-white"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <!-- END CONTENT BODY -->
</div>
@endsection
@section('script')
    {{-- Avtive --}}
    <script>
        $('.active--dashboard').addClass('active open');
    </script>
@endsection