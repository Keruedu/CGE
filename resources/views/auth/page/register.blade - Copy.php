@extends('web.layout.main')
@section('title','Đăng ký')
@section('keywords','')
@section('description','')
@section('style')
	<style type="text/css">
		body {
		    /*background-color: #f4f8fa;*/
		}
		main *{
			font-size: 13px;
		}
		.block-auth{
			padding: 60px 0;
		}
		.block-auth .box {
		    border: 1px solid #a7a9ac;
		    background-color: #FFF;
		    border-radius: 10px;
		    padding: 15px;
		}
		.block-auth .box .logo {
		    text-align: center;
		}
		.block-auth .title {
		    text-align: center;
		    color: #0a81e3;
		    font-weight: bold;
		    text-transform: uppercase;
		    font-size: 16px;
		    margin: 10px;
		}
		.block-auth, .block-auth input {
		    font-size: 13px;
		}
		.block-auth .btn-submit button.btn-2 {
		    color: #FFF;
		    background-color: #3b93d6;
		    text-align: center;
		    font-size: 13px;
		    border-radius: 7px;
		    margin: 2px 0;
		    width: 100%;
		    padding: 6px 0;
		    border: 0;
		}
		.block-auth .btn-submit button.btn-1 {
		    color: #FFF;
		    background-color: #55a22b;
		    text-align: center;
		    font-size: 13px;
		    border-radius: 7px;
		    margin: 10px 0;
		    width: 100%;
		    padding: 6px 0;
		    border: 0;
		}
		.block-auth .btn-submit .des {
		    font-size: 12px;
		}
	</style>
@endsection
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