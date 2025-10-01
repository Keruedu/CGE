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
					    <a href="{{route('account.index')}}"><button class="btn btn-light btn-aside active form-control">Tài khoản</button></a>
					    <a href="{{route('account.transactions')}}"><button class="btn btn-light btn-aside form-control">Lịch sử giao dịch</button></a>
					    <a href="{{route('account.themes')}}"><button class="btn btn-light btn-aside form-control">Upload &amp; Sản phẩm đang bán</button></a>
					    <a href="{{route('account.download')}}"><button class="btn btn-light btn-aside form-control">Sản phẩm đã mua</button></a>
					    <a href="{{route('account.coin')}}"><button class="btn btn-light btn-aside form-control">Nạp tiền</button></a>
					    <a href="{{route('account.widthdraw')}}"><button class="btn btn-light btn-aside form-control">Rút tiền</button></a>
					    <a href="{{route('user.logout')}}"><button class="btn btn-light btn-aside form-control">Đăng xuất</button></a>
					</div>
					<div class="col-md-9">
						<div class="card">
							@include('web.page.general.alert-status')
						    <div class="card-header"><strong>Thông tin tài khoản</strong></div>
						    <div class="card-body">
						    	<form action="{{route('user.post_change_info')}}" method="POST">
						    		@csrf
							    	<div class="row">
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Họ và Tên:</label>
											  	<input type="text" class="form-control" placeholder="Họ và Tên" name="name" value="{{Auth::user()->name}}">
											</div>
							    		</div>	
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Email:</label>
											  	<input type="text" class="form-control" placeholder="Email" name="email" value="{{Auth::user()->email}}" readonly="readonly">
											</div>
							    		</div>
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Điện thoại:</label>
											  	<input type="text" class="form-control" placeholder="Điện thoại" name="phone" value="{{Auth::user()->phone}}">
											</div>
							    		</div>
							    	</div>
						    		<div class="row">
						    			<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Thanh toán (Số tài khoản Vietcombank):</label>
											  	<input type="text" class="form-control" placeholder="Số tài khoản Vietcombank" name="acc_vcb" value="{{Auth::user()->acc_vcb}}">
											</div>
							    		</div>
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Thanh toán (Số điện thoại ví Momo):</label>
											  	<input type="text" class="form-control" placeholder="Số điện thoại ví Momo" name="acc_momo" value="{{Auth::user()->acc_momo}}">
											</div>
							    		</div>
						    		</div>
									<button type="submit" class="btn btn-primary">Cập nhật</button>
								</form>
						    </div> 

						    <div class="card-header"><strong>Đổi mật khẩu</strong></div>
						    <div class="card-body">
						    	<form action="{{route('user.post_change_password')}}" method="POST">
						    		@csrf
							    	<div class="row">
						    			<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Mật khẩu cũ:</label>
											  	<input type="password" class="form-control" placeholder="Mật khẩu cũ" name="old_password">
											</div>
							    		</div>
						    		</div>
							    	<div class="row">
						    			<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Mật khẩu mới:</label>
											  	<input type="password" class="form-control" placeholder="Mật khẩu mới" name="new_password">
											</div>
							    		</div>
							    		<div class="col-md-6">
							    			<div class="form-group">
											  	<label>Nhập lại mật khẩu mới:</label>
											  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu mới" name="confirm_new_password">
											</div>
							    		</div>
						    		</div>
						    		<button type="submit" class="btn btn-primary">Cập nhật</button>
					    		</form>
						    </div> 
						 </div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection