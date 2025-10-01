@extends('auth.layout.main')
@section('title','Đăng ký tài khoản')
@section('keywords','')
@section('description','')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							<div class="title">Đăng ký tài khoản</div>
							<form method="POST" action="{{route('web.post_register')}}">
								@csrf
								@include('auth.general.alert')
								<div class="form-group">
								  	<input type="text" class="form-control" placeholder="Họ tên" name="name" value="{{old('name')}}">
								</div>
								<div class="form-group">
								  	<input type="text" class="form-control" placeholder="Email" name="email" value="{{old('email')}}">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu" name="password">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu" name="confirm_password">
								</div>
								<div class="form-group">
								  	<input type="text" class="form-control" placeholder="Số điện thoại" name="phone" value="{{old('phone')}}">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-1">Đăng ký</button>
									<div class="des">Bạn đã có tài khoản? <a href="{{route('web.login')}}">Đăng nhập</a></div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection