@extends('layouts.web-user.main')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							@include('web-user.general.logo-auth')
							<div class="title-form-line-1">Thiết lập mật khẩu cấp 2</div>
							<div class="title-form-line-2">Vui lòng đặt một mật khẩu cấp 2 để tăng cường độ bảo mật cho tài khoản</div>
							<p></p>
							<form>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu cấp 2">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu cấp 2">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-2">Cập nhật</button>
									<button type="submit" class="btn btn-6">Quay lại</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection