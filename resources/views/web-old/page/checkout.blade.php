@extends('web.layout.main')
@section('title','Thanh toán')
@section('keywords','')
@section('description','')
@section('style')
    <link href="{{asset('style/admin/assets/global/plugins/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css" />
    <style type="text/css">
        .jumbotron {
            padding: 10px;
        }
        .bg-head{
            background-color: #52713e;
            color: #FFF
        }
        .form-submit *{
            font-size: 13px;
        }
        .form-submit{
            margin-top: 40px;
            margin-bottom: 40px;
        }
        table{
            background-color: #FFF;
        }
        .block-title{
            font-size: 28px;
            color: #f15b67;
            text-transform: uppercase;
            text-align: center;
        }
    </style>
@endsection
@section('content')
    <article>
        <section>
            <div class="box-breadcrumb" style="background-image: url(/style/web/images/bg-cover-breadcrumb.jpg);">
                <div class="container">
                    <div class="block-title">
                        <h3>Thanh toán</h3>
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
                <form method="POST" action="{{route('web.post_cart_checkout')}}" class="form-submit">
                    @csrf
                    @include('web.page.general.alert-status')
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td colspan="2" class="bg-head">Thông tin khách hàng</td>
                            </tr>
                            <tr>
                                <td style="width: 40%;">Họ tên <span class="text-danger">(*)</span></td>
                                <td>
                                    @auth
                                        <input type="text" class="form-control" placeholder="Họ Tên" name="fullname" value="{{Auth::user()->name}}" readonly="readonly">
                                    @endauth
                                    @guest
                                        <input type="text" class="form-control" placeholder="Họ Tên" name="fullname" value="">
                                    @endguest
                                </td>
                            </tr>
                            <tr>
                                <td>Điện thoại <span class="text-danger">(*)</span></td>
                                <td>
                                    <input type="text" class="form-control" placeholder="Điện thoại" name="phone" value="">
                                </td>
                            </tr>
                            <tr>
                                <td>Email <span class="text-danger">(*)</span></td>
                                <td>
                                    @auth
                                        <input type="text" class="form-control" placeholder="Email" name="email" value="{{Auth::user()->email}}" readonly="readonly">
                                    @endauth
                                    @guest
                                        <input type="text" class="form-control" placeholder="Email" name="email" value="">
                                    @endguest
                                </td>
                            </tr>
                            <tr>
                                <td>Địa chỉ <span class="text-danger">(*)</span></td>
                                <td>
                                    <input type="text" class="form-control" placeholder="Địa chỉ" name="address" value="">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bg-head">Thông tin thanh toán</td>
                            </tr>
                            <tr>
                                <td>Tổng tiền</td>
                                <td>
                                    <strong class="text-danger">{{number_format($data['price_total_bill'])}} đ</strong>
                                </td>
                            </tr>
                            <tr>
                                <td>Ghi chú</td>
                                <td>
                                    <textarea class="form-control" rows="5" name="note"></textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="button" style="text-align: right;">
                        <button type="submit" class="btn btn-primary">Hoàn tất</button>
                        <a href="{{route('web.cart')}}"><button type="button" class="btn btn-warning">Quay lại</button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection

