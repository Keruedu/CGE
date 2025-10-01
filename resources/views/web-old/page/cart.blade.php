@extends('web.layout.main')
@section('title','Giỏ hàng')
@section('keywords','')
@section('description','')
@section('image', '')
@section('style')
    <link href="{{asset('style/admin/assets/global/plugins/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css" />
    <style type="text/css">
        .jumbotron {
            padding: 10px;
        }
        .loading{
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.75);
            z-index: 1;
        }
        .loading .spinner-border{
            left: 50%;
            top: 50%;
        }
        .display-none{
            display: none;
        }
        .main-content *{
            font-size: 13px;
        }
        @media only screen and (max-width: 991px) {
            .only-pc{
                display: none;
            }
        }
        @media only screen and (min-width: 992px) {
            .only-mb{
                display: none;
            }
        }
        table{
            background-color: #FFF;
            background-color: #f5f5f5;
        }
        .main-content{
            padding: 40px 0;
            padding-top: 0;
        }
        /*----------------------------------------------*/
        /*---------CART---------------------------------*/
        /*----------------------------------------------*/
        .quantity{
            padding-left: 0;
            padding-right: 0;
        }
        .quantity .plus, .quantity .minus {
            display: block;
            float: left;
            cursor: pointer;
            border: 0px transparent;
            padding: 0;
            width: 30%;
            height: 40px;
            line-height: 40px;
            text-align: center;
            background-color: #EEE;
            font-size: 16px;
            font-weight: bold;
            transition: background-color .2s linear;
            -webkit-transition: background-color .2s linear;
            -o-transition: background-color .2s linear;
        }
        .quantity .qty {
            float: left;
            width: 40%;
            height: 40px;
            line-height: 40px;
            border: 0;
            border-left: 1px solid #DDD;
            border-right: 1px solid #DDD;
            background-color: #EEE;
            text-align: center;
            margin-bottom: 0;
        }
        /*----------------------------------------------*/
        /*---------END.CART-----------------------------*/
        /*----------------------------------------------*/
    </style>
@endsection
@section('content')
    <article>
        <section>
            <div class="box-breadcrumb" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
                <div class="container">
                    <div class="block-title">
                        <h3>Giỏ hàng</h3>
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
    </article>
    <br>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="main-content">
                    @if(!empty($data['list_product']))
                    <div class="reload-outer-cart position-relative">
                    <div class="loading position-absolute display-none">
                        <div class="spinner-border text-warning position-relative"></div>
                    </div>
                    <table class="table table-bordered only-pc">
                        <thead>
                            <tr>
                                <th style="width: 50px;">STT</th>
                                <th style="width: 150px;">Hình ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Thuộc tính</th>
                                <th class="text-right" style="width: 120px;">Đơn giá</th>
                                <th style="width: 150px;">Số lượng</th>
                                <th class="text-right" style="width: 120px;">Thành tiền</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                            @foreach($data['list_product'] as $item)
                                @php $i++; @endphp
                                <tr>
                                    <td>{{$i}}</td>
                                    <td><img src="{{$item['image']}}" alt="{{$item['title']}}" style="width: 150px;"></td>
                                    <td><a href="{{$item['url']}}">{{$item['title']}}</a></td>
                                    <td>
                                        @if(!empty($item['variant']))
                                        @foreach($item['variant'] as $key => $item_variant)
                                            <div><strong>{{$key}}: </strong>{{$item_variant}}</div>
                                        @endforeach
                                        @endif
                                    </td>
                                    <td class="text-right">{{number_format($item['price'])}} đ</td>
                                    <td>
                                        <div class="quantity product-quantity clearfix col-xs-6" style="width: 100%">
                                            <input type="hidden" name="id_product" class="id_product" value="{{$item['id']}}">
                                            <input type="hidden" name="id_variant" class="id_variant" value="{{$item['id_variant']}}">
                                            <input type="button" value="-" class="minus">
                                            <input type="text" step="1" min="1" name="quantity" value="{{$item['quantity']}}" title="Qty" class="qty" size="4">
                                            <input type="button" value="+" class="plus">
                                        </div>
                                    </td>
                                    <td class="text-right"><strong>{{number_format($item['price_total'])}} đ</strong></td>
                                    <td class="text-center"><a href="{{route("web.delete_cart_product",["id"=>$item['id'], "id_variant"=>$item["id_variant"]])}}"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="6" class="text-right">Tổng tiền</td>
                                <td class="text-right"><strong class="text-danger">{{number_format($data['price_total_bill'])}} đ</strong></td>
                                <td class="text-center">
                                    <a href="{{route('web.delete_all_cart_product')}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-bordered only-mb">
                        <thead style="display: none;">
                            <th></th>
                            <th></th>
                            <th></th>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                            @foreach($data['list_product'] as $item)
                                @php $i++; @endphp
                                <tr>
                                    <td style="width: 100px;"><img src="{{$item['image']}}" alt="{{$item['title']}}" style="width: 100%;"></td>
                                    <td>
                                        <p class="text-success"><strong>{{$item['title']}}</strong></p>
                                        <p>
                                            @if(!empty($item['variant']))
                                            @foreach($item['variant'] as $key => $item_variant)
                                                <div><strong>{{$key}}: </strong>{{$item_variant}}</div>
                                            @endforeach
                                            @endif
                                        </p>
                                        <p>Đơn giá: {{number_format($item['price'])}} đ</p>
                                        <p>
                                            <div class="quantity product-quantity clearfix col-xs-6" style="width: 100%">
                                                <input type="hidden" name="id_product" class="id_product" value="{{$item['id']}}">
                                                <input type="hidden" name="id_variant" class="id_variant" value="{{$item['id_variant']}}">
                                                <input type="button" value="-" class="minus">
                                                <input type="text" step="1" min="1" name="quantity" value="{{$item['quantity']}}" title="Qty" class="qty" size="4">
                                                <input type="button" value="+" class="plus">
                                            </div>
                                        </p>
                                        <p><strong>Thành tiền: {{number_format($item['price_total'])}} đ</strong></p>
                                    </td>
                                    <td class="text-center"><a href="{{route("web.delete_cart_product",["id"=>$item['id'], "id_variant"=>$item["id_variant"]])}}"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="2" class="text-right">Tổng tiền: <strong class="text-danger">{{number_format($data['price_total_bill'])}} đ</strong></td>
                                <td class="text-center"><a href="{{route('web.delete_cart_product')}}"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <div class="button" style="text-align: right;">
                        <a href="{{route('web.cart_checkout')}}"><button type="submit" class="btn btn-primary">Thanh toán</button></a>
                        <a href="{{route("web.product_all")}}"><button type="button" class="btn btn-warning">Tiếp tục mua hàng</button></a>
                    </div>
                    @else
                        <div class="alert alert-danger">
                            <div class="text-danger">Không có sản phẩm trong giỏ hàng</div>
                        </div>
                        <div class="button" style="text-align: right;">
                            <a href="{{route('web.home')}}"><button type="button" class="btn btn-warning">Quay lại</button></a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
   <script type="text/javascript">
        $(document).ready(function(){
            $("input.plus").click(function(){
                quantity = $(this).closest(".quantity").find("input.qty").val();
                quantity++;
                $(this).closest(".quantity").find("input.qty").val(quantity);
                id_product = $(this).closest(".quantity").find(".id_product").val();
                id_variant = $(this).closest(".quantity").find(".id_variant").val();
                amount_product = quantity;
                update_cart(id_product, amount_product, id_variant);
            });
        });
        $(document).ready(function(){
            $("input.minus").click(function(){
                quantity = $(this).closest(".quantity").find("input.qty").val();
                if(quantity > 0){
                    quantity--;
                    $(this).closest(".quantity").find("input.qty").val(quantity);
                }
                id_product = $(this).closest(".quantity").find(".id_product").val();
                id_variant = $(this).closest(".quantity").find(".id_variant").val();
                amount_product = quantity;
                update_cart(id_product, amount_product, id_variant);
            });
        });

        $(document).on('focusout', 'input[name=quantity]', function(){
            id_product = $(this).closest(".quantity").find(".id_product").val();
            id_variant = $(this).closest(".quantity").find(".id_variant").val();
            amount_product = $(this).val();
            update_cart(id_product, amount_product, id_variant);
        })

        function update_cart(id, amount, id_variant){
            $('.loading').removeClass('display-none');
            url = '{{route('edit_cart_product')}}';
            $.ajax({
                url:url,
                type:'GET',
                data:{
                    id: id,
                    amount: amount,
                    id_variant:id_variant,
                    _token :"{{ csrf_token() }}"
                }
            }).done(function(data){
                // reload table cart
                reload_cart();
            }).fail(function(data) {

            })
        }
        function reload_cart(){
            url = '{{route('web.cart_ajax_reload')}}';
            $.ajax({
                url:url,
                type:'GET',
                data:{}
            }).done(function(data){
                // reload table cart
                $('.reload-outer-cart').html(data)
                $('.loading').addClass('display-none');
            }).fail(function(data) {

            })
        }
    </script>
@endsection
