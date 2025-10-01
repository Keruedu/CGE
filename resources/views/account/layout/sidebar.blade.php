<!-- BEGIN SIDEBAR -->
<!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
<!-- DOC: Change data-auto-speed="200" to adjust the sub menu slide up/down speed -->
<div class="page-sidebar navbar-collapse collapse">
    <!-- BEGIN SIDEBAR MENU -->
    <!-- DOC: Apply "page-sidebar-menu-light" class right after "page-sidebar-menu" to enable light sidebar menu style(without borders) -->
    <!-- DOC: Apply "page-sidebar-menu-hover-submenu" class right after "page-sidebar-menu" to enable hoverable(hover vs accordion) sub menu mode -->
    <!-- DOC: Apply "page-sidebar-menu-closed" class right after "page-sidebar-menu" to collapse("page-sidebar-closed" class must be applied to the body element) the sidebar sub menu mode -->
    <!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
    <!-- DOC: Set data-keep-expand="true" to keep the submenues expanded -->
    <!-- DOC: Set data-auto-speed="200" to adjust the sub menu slide up/down speed -->
    <ul class="page-sidebar-menu  page-header-fixed " data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px">
        <!-- DOC: To remove the sidebar toggler from the sidebar you just need to completely remove the below "sidebar-toggler-wrapper" LI element -->
        <li class="sidebar-toggler-wrapper hide">
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
            <div class="sidebar-toggler"> </div>
            <!-- END SIDEBAR TOGGLER BUTTON -->
        </li>
        <li class="nav-item start active--dashboard">
            <a href="/">
                <i class="icon-home"></i>
                <span class="title">Trang chủ</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('account.index')}}">
                <i class="icon-user"></i>
                <span class="title">Tài khoản</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('account.transactions')}}">
                <i class="icon-diamond"></i>
                <span class="title">Lịch sử giao dịch</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('account.themes')}}">
                <i class="icon-cloud-upload"></i>
                <span class="title">Upload & Sản phẩm đang bán</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('account.download')}}">
                <i class="icon-folder-alt"></i>
                <span class="title">Sản phẩm đã mua</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('account.coin')}}">
                <i class="icon-diamond"></i>
                <span class="title">Nạp tiền</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('account.widthdraw')}}">
                <i class="icon-diamond"></i>
                <span class="title">Rút tiền</span>
            </a>
        </li>
        <li class="nav-item start active--dashboard">
            <a href="{{route('user.logout')}}">
                <i class="icon-logout"></i>
                <span class="title">Đăng xuất</span>
            </a>
        </li>
        
    <!-- END SIDEBAR MENU -->
</div>
<!-- END SIDEBAR -->