@extends('auth.layout.main')
@section('title','Đăng nhập')
@section('keywords','')
@section('description','')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							<div class="title">Đăng nhập tài khoản</div>
							<form action="{{route('web.post_login')}}" method="POST">
								@csrf
								@include('auth.general.alert')
								<div class="form-group">
								  	<input type="email" class="form-control" placeholder="Email đăng nhập" name="email">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu" name="password">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-2">Đăng nhập</button>
									<p></p>
									<div class="row">
										<div class="col-6"><div class="des">Bạn chưa có tài khoản? <a href="{{route('web.register')}}">Đăng ký</a></div></div>
										<div class="col-6 text-right"><a href="{{route('web.forgot_password')}}">Quên mật khẩu</a></div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection