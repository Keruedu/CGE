<!DOCTYPE html>
<html lang="vi">
    <head>
        @include('account.layout.style')
    </head>
    <body class="page-header-fixed page-sidebar-closed-hide-logo page-content-white">
       @include('account.layout.header')
        <div class="clearfix"> </div>
        <div class="page-container">
            <div class="page-sidebar-wrapper">
                @include('account.layout.sidebar')
            </div>
            @yield('content')
        </div>
        <div class="page-footer">
            <div class="page-footer-inner">2020</div>
            <div class="scroll-to-top">
                <i class="icon-arrow-up"></i>
            </div>
        </div>
        @include('account.layout.script')
    </body>

</html>