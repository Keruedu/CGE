<!-- Bootstrap core CSS -->
<link href="{{asset("style/web/css/bootstrap.min.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/slick.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/webslidemenu-effect.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/webslidemenu.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/slick-theme.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/jquery.fancybox.min.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/tree-menu.css")}}" rel="stylesheet">
<link href="{{asset("style/web/css/magiczoomplus.css")}}" rel="stylesheet">
<!-- Custom styles for this template -->
<link href="{{asset("style/web/css/style.css")}}" rel="stylesheet">
<!-- Custom Fonts -->
<link href="{{asset("style/web/css/fontawesome-all.min.css")}}" rel="stylesheet" type="text/css">

<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
<style type="text/css">
	@font-face {
	    font-family: 'palatino-linotype';
	    src: url('{{asset('style/web/fonts/palatino-linotype.ttf')}}') format('truetype');
	    font-weight: normal;
	    font-style: normal;
	}
	.box-header {
	    z-index: 999;
	}
	@media only screen and (max-width: 992px){
		.wsmenu>.wsmenu-list>li>.wsmegamenu .link-list li {
		    display: block;
		    text-align: center;
		    white-space: nowrap;
		    text-align: left;
		    padding-left: 50px;
		}
	}
	.wsmenu>.wsmenu-list>li>.wsmegamenu{
		box-shadow: 0;
	}
	.wsmenu>.wsmenu-list>li>.wsmegamenu.halfmenu {
	    width: 100%;
	    box-shadow: none;
	    border: 0;
	}
	.box-header .box-header-top {
	    border-bottom: 3px solid #EAC43B;
	    padding: 15px 0px;
	    background-color: #642e12;
	}
	.block-header-top--policy{
		color: #FFF;
	}
	.box-header-bottom .block-header-bottom--hotline{
		float: right;
	}
	.policy-item{
		margin-bottom: 6px;
	}
	.wsmenu>.wsmenu-list>li>a.active {
	    color: #592103;
	    border-color: #EAC43B;
	    background-color: #EAC43B;
	}
	.introdues-item h2 a {
	    color: #EAC43B;
	}
	.product-item .block-content .block-price span {
    	color: #EAC43B;
	    font-size: 18px;
	    font-weight: 700;
	}
	.box-collection .item-img{
		overflow: hidden;
	}
	.box-collection .item-img img{
		-webkit-transition: all .6s ease-out 0s;
	    -moz-transition: all .6s ease-out 0s;
	    transition: all .6s ease-out 0s;
	}
	.box-collection .item-img:hover .img-fluid{
		transform: scale(1.2);
	}
	.box-collection .item-img .title{
		position: absolute;
	    bottom: 0;
	    width: 100%!important;
	    height: auto!important;
	    text-align: center;
	    color: #FFF;
	    text-transform: uppercase;
	    font-size: 25px;
	}
	.box-collection .item-img .title img{
		width: 100%!important;
	    height: auto!important;
	}
	.box-introdues .block-header-title h2 {
	    color: #eac43b;
	    text-transform: uppercase;
	    font-size: 30px;
	    font-weight: 500;
	    margin-bottom: 30px;
	    font-family: 'palatino-linotype', sans-serif;
	}
	.box-product-wishlist .block-header-title h2 {
	    color: #eac43b;
	    text-align: center;
	    text-transform: uppercase;
	    font-size: 30px;
	    font-weight: 500;
	    margin-bottom: 30px;
	    font-family: 'palatino-linotype', sans-serif;
	}
	.block-header-top--logo{
		text-align: center;
	}
	.box-collection .item-img{
		position: relative;
	}
	.box-product-cat-home .block-header-title h2 {
	    font-size: 30px;
	    line-height: 40px;
	    font-weight: 500;
	    text-align: center;
	    color: #eac43b;
	    margin-bottom: 30px;
	    font-family: 'palatino-linotype', sans-serif;
	}
	.box-partner {
	    padding: 20px 0px;
	    background-color: #eac43b;
	}
	.box-breadcrumb .block-title{
		z-index: initial;
	}
	.wsmenu>.wsmenu-list>li>.wsmegamenu.halfmenu{
		width: 210px;
	}
	@media only screen and (max-width: 992px){
		.wsminicart {
		    width: 4%;
		    margin: 10px 0px 10px 5px;
		    line-height: 35px;
		    float: right;
		    margin-right: 25px;
		}
	}
	.MagicZoom, .mz-figure{
		z-index: initial!important;
	}
	@media only screen and (max-width: 992px){
		header{
			padding-top: 54px;
		}
	}
	.box-single-product--content .box-price {
	    font-size: 30px;
	    font-weight: 600;
	    color: #eac43c;
	}
	.box-footer img,
	.box-footer iframe{
		max-width: 100%;
	}
	/*Mobile*/
	@media only screen and (max-width: 991px){
		.wsmobileheader {
		    width: 100%;
		    display: block;
		    position: fixed;
		    top: 0;
		    left: 0;
		    z-index: 10002;
		    height: 54px;
		    background-color: rgb(100 46 18);
		    text-align: center;
		    -webkit-transition: all 0.25s ease-in-out;
		    -moz-transition: all 0.25s ease-in-out;
		    -o-transition: all 0.25s ease-in-out;
		    -ms-transition: all 0.25s ease-in-out;
		    transition: all 0.25s ease-in-out;
		    box-shadow: 0 0 1px rgba(0, 0, 0, .3);
		    border-bottom: 1px solid #FFF;
		}
	}
	@media (max-width: 480px){
		.wsmobileheader .smllogo {
		     margin-top: 5px!important; 
		     margin-bottom: initial!important; 
		}
	}
	@media only screen and (max-width: 991px){
		.wsanimated-arrow span, .wsanimated-arrow span:before, .wsanimated-arrow span:after {
		    background: #fff;
		}
		.ws-searchbox .fas,.minicart .fas{
			color: #FFF;
		}
		.box-introdues .block-viewmore {
		    text-align: center;
		    margin: 20px 0px;
		    margin-top: 0;
		}
		.box-introdues {
		    margin: 60px 0px 0px;
		}
		.box-product-wishlist {
		    margin-top: 60px;
		    padding-bottom: 0px;
		}
		.box-product-cat-home {
		    padding: 60px 0px 0px;
		}
		.introdues-item p {
		    height: 67px;
		    overflow: hidden;
		}
	}
</style>
@yield("style")