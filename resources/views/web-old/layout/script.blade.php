<!-- Bootstrap core JavaScript -->
<script src="{{asset("style/web/js/jquery-3.3.1.slim.min.js")}}"></script>
<script src="{{asset("style/web/js/popper.min.js")}}"></script>
<script src="{{asset("style/web/js/bootstrap.min.js")}}"></script>
<script src="{{asset("style/web/js/bootstrap-number-input.js")}}"></script>
<script src="{{asset("style/web/js/webslidemenu.js")}}"></script>
<script src="{{asset("style/web/js/slick.min.js")}}"></script>
<script src="{{asset("style/web/js/isotope.pkgd.min.js")}}"></script>
<script src="{{asset("style/web/js/imagesloaded.pkgd.js")}}"></script>
<script src="{{asset("style/web/js/jquery.fancybox.min.js")}}"></script>
<script src="{{asset("style/web/js/tree-menu-jquery.js")}}"></script>
<script src="{{asset("style/web/js/magiczoomplus.js")}}"></script>
<script src="{{asset("style/web/js/site.js")}}"></script>
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5fa3a4ae613f1c78e6083860/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
<script>
	count_cart_product();
	function count_cart_product(){
        $.ajax({
            url:"https://mybirdnest.vn/count-product-cart",
            type:'GET',
            data:{
                _token :"zBJmthmr4lZIRw5WlXaeY9I2xMkL9WPlhZddRtRp"
            }
        }).done(function(data){
            $(".number-minicart").html(data);
        }).fail(function(data) {
            console.log("Lỗi");
        })
    }
</script>
@yield("script")