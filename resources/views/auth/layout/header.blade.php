<nav class="navbar navbar-expand-md bg-dark navbar-dark">
    <a class="navbar-brand" href="/">Logo</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="/">Trang chủ</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}">Giao diện</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{route('web.post_all',['alias_cat_post'=>'bai-viet'])}}">Tin tức</a>
            </li>    
        </ul>
    </div>  
</nav>