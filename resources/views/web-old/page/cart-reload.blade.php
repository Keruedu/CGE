<div class="loading position-absolute display-none">
    <div class="spinner-border text-warning position-relative"></div>
</div>
<div class="table-responsive">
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
            <td class="text-center"><a href="{{route('web.delete_all_cart_product')}}"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
        </tr>
    </tbody>
</table>
</div>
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

    function update_cart(id, amount, variant_size, variant_color){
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