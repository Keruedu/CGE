@extends('account.layout.main')
@section('title','Lịch sử gia dịch')
@section('keywords','')
@section('description','')
@section('content')
	<main>
		<div class="container">
			<div class="block-content">
				<div class="row">
					<div class="col-md-3">
						<div class="text-center">
							Số dư: <strong class="text-danger">{{number_format(Auth::user()->balance)}} đ</strong>
						</div>
						<p></p>
					    <a href="{{route('account.index')}}"><button class="btn btn-light btn-aside form-control">Tài khoản</button></a>
					    <a href="{{route('account.transactions')}}"><button class="btn btn-light btn-aside active form-control">Lịch sử giao dịch</button></a>
					    <a href="{{route('account.themes')}}"><button class="btn btn-light btn-aside form-control">Upload &amp; Sản phẩm đang bán</button></a>
					    <a href="{{route('account.download')}}"><button class="btn btn-light btn-aside form-control">Sản phẩm đã mua</button></a>
					    <a href="{{route('account.coin')}}"><button class="btn btn-light btn-aside form-control">Nạp tiền</button></a>
					    <a href="{{route('account.widthdraw')}}"><button class="btn btn-light btn-aside form-control">Rút tiền</button></a>
					    <a href="{{route('user.logout')}}"><button class="btn btn-light btn-aside form-control">Đăng xuất</button></a>
					</div>
					<div class="col-md-9">
						<div class="card">
						    <div class="card-header"><strong>Lịch sử giao dịch</strong></div>
						    <div class="card-body">
						    	<table id="example" class="table table-striped table-bordered" style="width:100%">
							        <thead>
							            <tr>
							                <th>#</th>
							                <th>Số tiền</th>
							                <th>Hình thức</th>
							                <th>Mô tả</th>
							                <th>Trạng thái</th>
							                <th>Thời gian</th>
							            </tr>
							        </thead>
							        <tbody>
							        	@if(!empty($data))
							        	@php $i = 0; @endphp
							        	@foreach($data as $item)
							        		@php $i++; @endphp
							        		@php
							        			$str_status = '';
							        			if($item->proccess == 1){
							        				$str_status = "<span class='text-success'>Thành công</span>";
							        			}
							        			if($item->proccess == 2){
							        				$str_status = "<span class='text-warning'>Đang xử lý</span>";
							        			}
							        			if($item->proccess == 3){
							        				$str_status = "<span class='text-danger'>Thất bại</span>";
							        			}
							        		@endphp
							        		<tr>
							        			<td>{{$i}}</td>
							        			<td>@if($item->status == 1) + @else - @endif {{number_format($item->value)}}</td>
							        			<td>{{$item->content}}</td>
							        			<td>{{$item->description}}</td>
							        			<td><b>{!!$str_status!!}</b></td>
							        			<td>{{date('Y-m-d H:i:s', strtotime($item->created_at))}}</td>
							        		</tr>
							        	@endforeach
							        	@endif
							        </tbody>
							    </table>
						    </div>

						 </div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection
@section('script')
	<script>
		$(document).ready(function() {
		    $('#example').DataTable({
		    	'order':[ 0, 'desc' ]
		    });
		} );
	</script>
@endsection