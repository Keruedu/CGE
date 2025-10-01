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
            <a href="{{route('admin.dashboard')}}">
                <i class="icon-home"></i>
                <span class="title">Dashboard</span>
            </a>
        </li>
        <li class="nav-item start active--baiviet">
            <a href="javascript:;" class="nav-link nav-toggle">
                <i class="fa fa-file-text" aria-hidden="true"></i>
                <span class="title">Bài viết</span>
                <span class="selected"></span>
                <span class="arrow open"></span>
            </a>
            <ul class="sub-menu">
                <li class="nav-item start active--danhmucbaiviet">
                    <a href="{{route('admin.cat-post.index')}}" class="nav-link ">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <span class="title">Danh mục bài viết</span>
                    </a>
                </li>
                <li class="nav-item start active--danhsachbaiviet">
                    <a href="{{route('admin.post.index')}}" class="nav-link ">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <span class="title">Danh sách bài viết</span>
                    </a>
                </li>
                <li class="nav-item start active--thembaiviet">
                    <a href="{{route('admin.post.create')}}" class="nav-link ">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <span class="title">Thêm bài viết</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item start active--page-static">
            <a href="{{route('admin.page.index')}}">
                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                <span class="title">Trang tĩnh</span>
            </a>
        </li>
        <li class="nav-item start active--images">
            <a href="{{route('admin.images.index')}}">
                <i class="fa fa-picture-o" aria-hidden="true"></i>
                <span class="title">Hình ảnh</span>
            </a>
        </li>
        {{-- <li class="nav-item start active--transactions">
            <a href="{{route('admin.transactions.index')}}">
                <i class="fa fa-picture-o" aria-hidden="true"></i>
                <span class="title">Giao dịch</span>
            </a>
        </li> --}}
        <li class="nav-item start active--contact">
            <a href="{{route('admin.contact.index')}}">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span class="title">Liên hệ</span>
            </a>
        </li>
         <li class="nav-item start active--meta">
            <a href="{{route('admin.meta.index')}}">
                <i class="fa fa-cog" aria-hidden="true"></i>
                <span class="title">Meta</span>
            </a>
        </li>
        <li class="nav-item start active--config">
            <a href="{{route('admin.config.index')}}">
                <i class="fa fa-cog" aria-hidden="true"></i>
                <span class="title">Cấu hình</span>
            </a>
        </li>
        {{-- <li class="nav-item start active--menu">
            <a href="{{route('admin.menu.index')}}">
                <i class="fa fa-bars" aria-hidden="true"></i>
                <span class="title">Menu</span>
            </a>
        </li> --}}
        <li class="nav-item start active--admin">
            <a href="javascript:;" class="nav-link nav-toggle">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span class="title">Admin</span>
                <span class="selected"></span>
                <span class="arrow open"></span>
            </a>
            <ul class="sub-menu">
                <li class="nav-item start active--danhsachadmin">
                    <a href="{{route('admin.index')}}" class="nav-link ">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <span class="title">Danh sách Admin</span>
                    </a>
                </li>
                <li class="nav-item start active--themadmin">
                    <a href="{{route('admin.create')}}" class="nav-link ">
                        <i class="fa fa-cog" aria-hidden="true"></i>
                        <span class="title">Thêm Admin</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="{{asset('doupload?type=Images&CKEditor=ck-description&CKEditorFuncNum=1&langCode=vi')}}" target="_blank">
                <i class="icon-home"></i>
                <span class="title">DS Hình ảnh</span>
            </a>
        </li>
    <!-- END SIDEBAR MENU -->
</div>
<!-- END SIDEBAR -->