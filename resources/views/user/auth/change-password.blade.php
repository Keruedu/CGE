@extends('layouts.web-user.main')
@section('title', 'Đổi mật khẩu')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							@include('web-user.general.logo-auth')
							<div class="title-form-line-1">Thay đổi mật khẩu Dragon ID</div>
							<div class="title-form-line-2">
								<div>Đã một thời gian dài rồi bạn chưa thay đổi mật khẩu.</div>
								<div>Hãy đặt cho mình một mật khẩu mới để tăng độ bảo mật cho tài khoản nhé.</div>
							</div>
							<p></p>
							<form action="{{route('user.post_change_password')}}" method="POST">
								@csrf
								@include('web-user.general.alert')
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu cũ" name="old-password">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu mới"  name="new-password">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu mới" name="confirm-new-password">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-2">Cập nhật</button>
									<a href="{{route('user.edit_user')}}"><button type="button" class="btn btn-6">Quay lại</button></a>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection