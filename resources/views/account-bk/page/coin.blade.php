@extends('account.layout.main')
@section('title','Thông tin cá nhân')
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
					    <a href="{{route('account.coin')}}"><button class="btn btn-light btn-aside form-control active">Nạp tiền</button></a>
					    <a href="{{route('account.widthdraw')}}"><button class="btn btn-light btn-aside form-control">Rút tiền</button></a>
					    <a href="{{route('user.logout')}}"><button class="btn btn-light btn-aside form-control">Đăng xuất</button></a>
					</div>
					<div class="col-md-9">
						<div class="card">
							@include('web.page.general.alert-status')
						    <div class="card-header"><strong>Nạp tiền vào tài khoản</strong></div>
						    <div class="card-body">
						    	<div class="alert alert-warning">
								    <strong>Vui lòng chuyển khoản vào STK bên dưới và đọc kỹ chú thích:</strong>
								    <div>
								    	<ul style="padding-left: 15px;margin-bottom: 0;">
								    		<li>Không chịu trách nhiệm nếu giao dịch chuyển khoản sai nội dung.</li>
								    		<li><b><font color="red">Tiền</font></b> sẽ được <b><font color="red">cộng vào tài khoản tự động</font></b> sau khi chuyển khoản thành công.</li>
								    		<li>Giao dịch khác ngân hàng có thể bị chậm vào buổi tối, nếu đợi lâu vui lòng liên hệ quản trị viên.</li>
											<li>Hotline hỗ trợ 24/24. Mr.Phúc 0846686663 / Mr.Tình 0903100600</li>
								    	</ul>
								    </div>
								 </div>
								 <p></p>
								 <div>
								    <strong>Nội dung chuyển khoản</strong>
								    <p></p>
								    <div class="row">
								    	<div class="col-md-4">
									    	<input type="text" class="form-control" name="" value="NAPXU{{Auth::user()->id}}" disabled="disabled">
									    </div>
								    </div>
								 </div>
								 <p></p>
								 <div class="alert alert-info">
								    <ul style="padding-left: 15px;margin-bottom: 0;">
								    	<li>Ngân hàng Vietcombank.</li>
								    	<li>STK: 0231000043205</li>
								    	<li>Chủ tài khoản: ĐẶNG XUÂN TINH</li>
								    </ul>
								 </div>
						    </div> 
						    <div class="card-header"><strong>Lịch sử nạp thành công</strong></div>
						    <div class="card-body">
						    	<table id="example" class="table table-striped table-bordered" style="width:100%">
							        <thead>
							            <tr>
							                <th>#</th>
							                <th>Số tiền nạp</th>
							                <th>Hình thức</th>
							                <th>Mô tả</th>
							                <th>Thời gian</th>
							            </tr>
							        </thead>
							        <tbody>
							        	@if(!empty($data))
							        	@php $i = 0; @endphp
							        	@foreach($data as $item)
							        		@php $i++; @endphp
							        		<tr>
							        			<td>{{$i}}</td>
							        			<td>{{number_format($item->value)}}</td>
							        			<td>{{$item->content}}</td>
							        			<td>{{$item->description}}</td>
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