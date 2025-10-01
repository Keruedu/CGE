<!DOCTYPE html>
<html lang="vi">
    <head>
        @include('admin.layout.style')
    </head>
    <body class="page-header-fixed page-sidebar-closed-hide-logo page-content-white">
       @include('admin.layout.header')
        <div class="clearfix"> </div>
        <div class="page-container">
            <div class="page-sidebar-wrapper">
                @include('admin.layout.sidebar')
            </div>
            @yield('content')
        </div>
        <div class="page-footer">
            <div class="page-footer-inner">{{now()}}</div>
            <div class="scroll-to-top">
                <i class="icon-arrow-up"></i>
            </div>
        </div>
        @include('admin.layout.script')
    </body>

</html>