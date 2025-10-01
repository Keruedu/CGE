<div class="ui inverted vertical masthead center aligned segment search-header" id="particles-js">
    <div class="ui container">
        <div class="ui large secondary inverted pointing menu">
            <a class="toc item">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </a>
			<a href="/" class="active item">
            <img class="logo" src="https://chontheme.com/uploads/ck/images/logo-baner/logoct.png">{!! trans("Chọn Theme") !!}</a>
            <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("THEMES") !!}<!--<span class="ui red label">Hot</span>--></a>
            <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("PLUGIN") !!}<!--<span class="ui teal label">VIP</span>--></a>
            <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("CODE") !!}</a>
            <a href="{{route('web.post_all',['alias_cat_post'=>'bai-viet'])}}" class="item">{!! trans("BLOG") !!}</a>

            @guest
            <div class="item" id="register">
                <a href="{{route('web.register')}}" style="color: #00000099;"><button class="ui button">{!! trans("Đăng ký") !!}</button></a>
				<!--test -->
                <a href="{{route('web.login')}}" style="color: #FFF;"><button class="ui teal button">{!! trans("Đăng nhập") !!}</button></a>
				<!-- test -->
            </div>
			<div class="item right" id="login">
                <a href="https://chontheme.com/account/themes" style="color: #FFF;">
                <button class="ui big red fluid button">
                    {!! trans("Upload") !!}
                </button>
                </a>
            </div>
            @endguest

            @auth
            <a href="#" class="item right">
                <button class="ui teal right labeled icon button">
                    <i class="right money bill alternate outline icon"></i>
                    {{number_format(Auth::user()->balance)}} đ
                </button>
            </a>
            <div class="ui simple dropdown item">
                 &nbsp;&nbsp;
                {{Auth::user()->name}}<i class="dropdown icon"></i>
                <div class="menu">
                    <a class="item" href="{{route('account.index')}}">{!! trans("Tài khoản") !!}</a>
                    <div class="divider"></div>
                    <a class="item" href="{{route('user.logout')}}">{!! trans("Đăng xuất") !!}</a>
                </div>
            </div>
            @endauth
        </div>
    </div>
    <div class="ui main container transparent" id="search-theme">
        <h1 class="ui inverted">
            {!! trans("Chọn Themes") !!}
        </h1>
        <h2 id="typing-text-header"></h2>
        <br />
        <div class="ui fluid search search-theme-box">
            <form action="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" method="GET">
                <div class="ui fluid icon input">
                    <input class="prompt search-theme-input" type="text" placeholder="{!! trans("Nhập từ khoá tìm kiếm...") !!}" name="search">
                    <i class="search icon fa fa-search" aria-hidden="true" style="color: #FFF;cursor: pointer;"></i>
                </div>
            </form>
        </div>
    </div>
</div>
