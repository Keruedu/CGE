@extends('account.layout.main')
@section('title','Rút tiền')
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
					    <a href="{{route('account.transactions')}}"><button class="btn btn-light btn-aside form-control">Lịch sử giao dịch</button></a>
					    <a href="{{route('account.themes')}}"><button class="btn btn-light btn-aside form-control">Upload &amp; Sản phẩm đang bán</button></a>
					    <a href="{{route('account.download')}}"><button class="btn btn-light btn-aside form-control">Sản phẩm đã mua</button></a>
					    <a href="{{route('account.coin')}}"><button class="btn btn-light btn-aside form-control">Nạp tiền</button></a>
					    <a href="{{route('account.widthdraw')}}"><button class="btn btn-light btn-aside active form-control">Rút tiền</button></a>
					    <a href="{{route('user.logout')}}"><button class="btn btn-light btn-aside form-control">Đăng xuất</button></a>
					</div>
					<div class="col-md-9">
						<div class="card">
							@include('web.page.general.alert-status')
						    <div class="card-header"><strong>Rút tiền</strong></div>
						    <div class="card-body">
						    	<form action="{{route('account.request_widthdraw')}}" method="POST">
						    		@csrf
							    	<div class="alert alert-warning">
									    <strong>Vui lòng đọc kĩ hướng dẫn rút tiền:</strong>
									    <div>
									    	<ul style="padding-left: 15px;margin-bottom: 0;">
									    		<li>Bạn đang có <strong class="text-danger">{{number_format(Auth::user()->balance)}}</strong> đ</li>
									    		<li>Số Tiền có thể rút tôi thiểu là 100.000 đ</li>
									    		<li>Phí rút tiền là 20%. có thể mất tôi đa 24h để xử lý lệch rút</li>
									    		<li>Nếu đợi lâu vui lòng liên hệ quản trị viên.</li>
									    	</ul>
									    </div>
									 </div>
									 <p></p>
									 <div class="row">
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Phương thức rút:</label>
											  	<select class="form-control" name="gate">
											  		<option value="Vietcombank">Vietcombank</option>
											  		<option value="momo">Momo</option>
											  	</select>
											</div>
							    		</div>	
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Số tiền rút:</label>
											  	<input type="number" class="form-control" placeholder="Số tiền rút" name="value">
											</div>
							    		</div>
							    	</div>
							    	<button type="submit" class="btn btn-primary">Thực hiện rút</button>
							    </form>

						    </div>
						    <div class="card-header"><strong>Lịch sử rút</strong></div>
						    <div class="card-body">
						    	<table id="example" class="table table-striped table-bordered" style="width:100%">
							        <thead>
							            <tr>
							                <th>#</th>
							                <th>Số tiền rút</th>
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
							        			<td>{{number_format($item->value)}}</td>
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