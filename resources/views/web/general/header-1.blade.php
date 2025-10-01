<!-- Following Menu -->
<div class="ui large top fixed inverted hidden menu">
        <div class="ui container">
        <a href="/" class="active item">
        <img class="logo" src="https://chontheme.com/uploads/ck/images/logo-baner/logoct.png">{!! trans("Chọn Theme") !!}</a>
        <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("THEMES") !!}<!--<span class="ui red label">Hot</span>--></a>
        <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("PLUGIN") !!}<!--<span class="ui teal label">VIP</span>--></a>
		<a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("CODE") !!}</a>
        <a href="{{route('web.post_all',['alias_cat_post'=>'bai-viet'])}}" class="item">{!! trans("BLOG") !!}</a>
        @guest
        <div class="item right">
            <a href="{{route('web.login')}}" style="color: #FFF;"> <button class="ui teal button mobile-menu" id="login-modal">{!! trans("Đăng nhập") !!}</button></a>
            <a href="{{route('web.register')}}" style="color: #00000099;"><button class="ui button mobile-menu" id="register-modal">{!! trans("Đăng ký") !!}</button></a>
            <a href="https://chontheme.com/account/themes" style="color: #00000099;"><button class="ui red button mobile-menu" id="register-modal">{!! trans("Upload") !!}</button></a>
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
				<div class="divider"></div>
                <a class="item" href="https://chontheme.com/account/themes">{!! trans("Đăng bán") !!}</a>
            </div>
        </div>
        @endauth
    </div>
</div>
<!-- Sidebar Menu -->
<div class="ui vertical inverted sidebar right menu mobile-menu">
    @guest
    <div class="item right">
        <a href="{{route('web.login')}}" style="color: #FFF;"><button class="ui teal button mobile-menu" id="login-modal">{!! trans("Đăng nhập") !!}</button></a>
        <a href="{{route('web.register')}}" style="color: #00000099;"><button class="ui button mobile-menu" id="register-modal">{!! trans("Đăng ký") !!}</button></a>

    </div>
    @endguest
    @auth
    <div class="ui right simple dropdown item">
        {{Auth::user()->name}}<i class="dropdown icon"></i>
        <div class="menu">
            <a class="item" href="{{route('account.index')}}">{!! trans("Tài khoản") !!}</a>
            <div class="divider"></div>
            <a class="item" href="{{route('user.logout')}}">{!! trans("Đăng xuất") !!}</a>
			<div class="divider"></div>
            <a class="item" href="https://chontheme.com/account/themes">{!! trans("Đăng bán") !!}</a>
        </div>
    </div>
    @endauth
    <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("THEMES") !!}<span class="ui red label">Hot</span></a>
    <a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("PLUGIN") !!}<span class="ui teal label">VIP</span></a>
	<a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("CODE") !!}<span class="ui red label">Hot</span></a>
	<a href="{{route('web.product_all',['alias_cat_product'=>'san-pham'])}}" class="item">{!! trans("KHÓA HỌC") !!}<span class="ui teal label">VIP</span></a>
    <a href="{{route('web.post_all',['alias_cat_post'=>'bai-viet'])}}" class="item">{!! trans("TIN TỨC") !!}</a>
</div>
