@extends('layouts.web-user.main')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							@include('web-user.general.logo-auth')
							<div class="title-form-line-1">Xác nhận cập nhật email</div>
							<div class="title-form-line-2">
								<div>Một mã xác nhận đã được gửi tới email <span class="text-primary">abcd@gmail.com</span>.</div>
								<div>Hãy nhập mã xác nhận để hoàn thành quá trình cập nhật email.</div>
							</div>
							<p></p>
							<form>
								<div class="form-group">
								  	<input type="text" class="form-control" placeholder="Mã xác nhận">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-2">Cập nhật</button>
									<button type="submit" class="btn btn-6">Quay lại</button>
								</div>
								<div class="text-des">
									<p></p>
									<div>1. Nếu chưa nhận được mã xác thực tài khoản vui lòng kiểm tra thư mục Spam hoặc kiểm tra lại độ chính xác của email.</div>
									<div>2. Tổng đài hỗ trợ:  <strong class="text-primary">1900 0000</strong></div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection