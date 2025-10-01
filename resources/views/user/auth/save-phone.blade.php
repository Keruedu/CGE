@extends('layouts.web-user.main')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							@include('web-user.general.logo-auth')
							<div class="title-form-line-1">Cập nhật số điện thoại</div>
							<div class="title-form-line-2">
								<div>Vui lòng cập nhật đúng số điện thoại để tăng cường bảo mật tài khoản & lấy lại mật khẩu.</div>
								<div>Bạn còn 3 lần cập nhật.</div>
							</div>
							<p></p>
							<form>
								<div class="form-group">
								  	<input type="text" class="form-control" placeholder="Số điện thoại">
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