@extends('web.layout.main')
@section('title','Đổi mật khẩu')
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
		
	</style>
@endsection
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							<div class="title">Đổi mật khẩu</div>
							<form method="POST" action="{{route('user.post_change_password')}}">
								@csrf
								@include('auth.general.alert')
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu cũ" name="old_password">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu mới" name="new_password">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu mới" name="confirm_new_password">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-1">Cập nhật</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection