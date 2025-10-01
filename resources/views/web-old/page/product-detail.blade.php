@extends('web.layout.main')
@section('title',$data['detail_product']['title'])
@section('keyword',$data['detail_product']['keyword'])
@section('description',$data['detail_product']['meta_description'])
@section('image','')
@section("style")
    <style>
        .box-single-product--content .type-product-item ul li a:active, .box-single-product--content .type-product-item ul li a.active {
            border-color: #47100e;
            background: #774543;
            color: #f1f1f1;
        }
    </style>
@endsection
@section('content')
<article>
    <section>
        <div class="box-breadcrumb" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
            <div class="container">
                <div class="block-title">
                    <h3>Tin Tức</h3>
                    <ol class="breadcrumb">
                        @if(!empty($data['breadcrumb']))
                        @foreach($data['breadcrumb'] as $item)
                            <li><a href="{{$item["link"]}}">{{$item["title"]}}</a></li>
                        @endforeach
                        @endif
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="box-warpper-single-shop">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="detail-product--slider-producted">
                            <div class="slider-thumbnail-navigation">

                                <div class="item">
                                    <a data-zoom-id="Zoom-detail" href="{{$data['detail_product']['photo']}}" title="{{$data['detail_product']['title']}}" data-image="{{$data['detail_product']['title']}}">
                                        <img width="180" height="180" src="{{$data['detail_product']['photo']}}" alt="{{$data['detail_product']['title']}}" class="img-fluid"/>
                                    </a>
                                </div>
                                {{-- <div class="item">
                                    <a data-zoom-id="Zoom-detail" href="{{$data['detail_product']['photo']}}" title="{{$data['detail_product']['title']}}" data-image="{{$data['detail_product']['title']}}">
                                        <img width="180" height="180" src="{{$data['detail_product']['photo']}}" alt="{{$data['detail_product']['title']}}" class="img-fluid"/>
                                    </a>
                                </div> --}}

                            </div>
                            <div class="slider-producted">
                                <a id="Zoom-detail" class="item MagicZoom" href="{{$data['detail_product']['photo']}}" title="{{$data['detail_product']['title']}}">
                                    <img class="img-fluid" src="{{$data['detail_product']['photo']}}" alt="{{$data['detail_product']['title']}}">
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="box-single-product--content">
                            <h1>{{$data['detail_product']['title']}}</h1>
                            <div class="box-price">
                                @if($data['detail_product']['price_min'] == $data['detail_product']['price_max'])
                                    <span class="min-price">{{ number_format($data['detail_product']['price_min']) }} ₫</span>
                                @else
                                    <span class="min-price">{{number_format($data['detail_product']['price_min'])}} ₫</span> - <span class="max-price">{{number_format($data['detail_product']['price_max'])}} ₫</span>
                                @endif
                            </div>
                            <div class="block-slogan"><p>{!!$data['detail_product']['description']!!}</p></div>
                            @if($data['detail_product']['type'] == 2)
                                @if(!empty($data['array_variant']))
                                <div class="block-type-product">
                                    @foreach($data['array_variant'] as $item)
                                        <div class="type-product-item">
                                            @if(!empty($item["thuoc-tinh"]))
                                            @foreach($item["thuoc-tinh"] as $key_thuoctinh => $value_thuoctinh)
                                                <label>{{$value_thuoctinh}}</label>                   
                                            @endforeach
                                            @endif
                                            <ul>
                                                @if(!empty($item["giatri-thuoctinh"]))
                                                @foreach($item["giatri-thuoctinh"] as $key_giatri_thuoctinh => $value_giatri_thuoctinh)
                                                    <li><a href="#" data-key="{{$key_giatri_thuoctinh}}">{{$value_giatri_thuoctinh}}</a></li>                      
                                                @endforeach
                                                @endif
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                                @endif
                            @endif
                            <div class="box-single-product--content">
                                <div class="box-price"><span class="load-price"></span></div>
                            </div>
                            <div class="form-addcart-single">
                                <form action="#">
                                    <input type="number" class="after-btn-single form-control" name="amount" value="1" min="1" max="100">
                                    <div class="block-single-action">
                                        <button type="submit" class="btn btn-addcart"><i class="fas fa-cart-plus"></i> THÊM VÀO GIỎ HÀNG</button>
                                    </div>
                                </form>
                            </div>
                            {{-- <div class="block-meta-producted">
                                <p><strong>Mã SP:</strong> THABO2-THALO1G-THALO1</p>
                                <p><strong>Từ khóa:</strong> <a href="#">nuoc yen sao</a>, <a href="#">nuoc yen sao khanh hoa</a>, <a href="#">yến chưng đóng chai</a>, <a href="#">yến chưng đường phèn</a>, <a href="#">yến sào khánh hòa</a></p>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-warpper-description-single">
            <div class="container">
                <div class="block-heading-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#description-1" role="tab">Chi tiết sản phẩm</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#description-2" role="tab">Hướng dẫn sử dụng</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="description-1" role="tabpanel">
                        <div class="block-content">
                            {!!$data['detail_product']['content']!!}
                        </div>
                    </div>
                    <div class="tab-pane fade" id="description-2" role="tabpanel">
                        Đang cập nhật
                    </div>
                </div>
            </div>
        </div>
    </section>
    <input type="hidden" name="id_variant" value="0">
    <input type="hidden" name="status_product" value="0">
</article>
@endsection
@section("script")
    <script>
        $('.type-product-item ul li a').each(function(i) {
            $(this).click(function(e){
                e.preventDefault();
                $(this).closest(".type-product-item").find("ul li a").removeClass("active");
                $(this).addClass("active");
                get_variant();
            });
        });
        function get_variant(){
            var str_variant = "";
            var id = {{$data['detail_product']["id"]}};
            $('.type-product-item ul li a').each(function(i) {
                if($(this).hasClass("active")){
                    var key = $(this).data("key") + "|";
                    str_variant += key;
                }
            });
            str_variant = str_variant.slice(0, -1);
            var get_url = "{{route("web.product_detail.ajax",["id"=>":id","code_variant_value"=>":code_variant_value"])}}";
            get_url = get_url.replace(":id", id);
            get_url = get_url.replace(":code_variant_value", str_variant);
            $.ajax({
                url:get_url,
                type:'GET',
                data:{
                    _token :"{{ csrf_token() }}"
                }
            }).done(function(data){
                if(data.status == 0){
                    $(".load-price").html("Không tìm thấy sản phẩm");
                    $("input[name=status_product]").val(0);
                }else{
                    $(".load-price").html(numberWithCommas(data.detail_product.price) + " ₫");
                    $("input[name=id_variant]").val(data.detail_product.id_variant);
                    $("input[name=status_product]").val(1);
                }
            }).fail(function(data) {
                console.log("Lỗi");
            })
        }
        function numberWithCommas(x) {
            if(x){
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }else{
                return 0;
            }
        }
        $(document).on("click",".btn-addcart",function(){
            @if(!empty($data['detail_product']))
                @if($data['detail_product']["type"] == 1)
                    var id_product = {{$data['detail_product']["id"]}};
                    var id_variant = 0;
                    var amount = $("input[name=amount]").val();

                    $.ajax({
                        url:"{{route("add_to_cart_product")}}",
                        type:'GET',
                        data:{
                            id: id_product,
                            id_variant: id_variant,
                            amount:amount,
                            _token :"{{ csrf_token() }}"
                        }
                    }).done(function(data){
                        alert("Thêm sản phẩm thành công");
                        count_cart_product();
                    }).fail(function(data) {
                        console.log("Lỗi");
                    })
                @else
                    var status_product = $("input[name=status_product]").val();
                    if(status_product == 0){
                        alert("Vui lòng chọn sản phẩm");
                        return false;
                    }else{
                        var id_product = {{$data['detail_product']["id"]}};
                        var id_variant = $("input[name=id_variant]").val();
                        var amount = $("input[name=amount]").val();

                        $.ajax({
                            url:"{{route("add_to_cart_product")}}",
                            type:'GET',
                            data:{
                                id: id_product,
                                id_variant: id_variant,
                                amount:amount,
                                _token :"{{ csrf_token() }}"
                            }
                        }).done(function(data){
                            alert("Thêm sản phẩm thành công");
                            count_cart_product();
                        }).fail(function(data) {
                            console.log("Lỗi");
                        })
                    }
                @endif
            @endif
            
            return false;
        })
        function count_cart_product(){
            $.ajax({
                url:"{{route("web.ajax_count_product_cart")}}",
                type:'GET',
                data:{
                    _token :"{{ csrf_token() }}"
                }
            }).done(function(data){
                $(".number-minicart").html(data);
            }).fail(function(data) {
                console.log("Lỗi");
            })
        }
    </script>
@endsection