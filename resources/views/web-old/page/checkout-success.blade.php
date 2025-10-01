@extends('web.layout.main')
@section('description','')
@section('title','Hoàn tất')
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
        <div class="main-conrtent">
            @include('web.page.general.alert-status')
            <div class="button" style="text-align: center;">
                <a href="{{route('web.home')}}"><button type="button" class="btn btn-warning">Quay lại</button></a>
            </div>
        </div>
        <br>
    </div>
@endsection
@section('script')
@endsection
