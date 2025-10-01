@extends('auth.layout.main')
@section('title','Lấy lại mật khẩu')
@section('keywords','')
@section('description','')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							<div class="title">Lấy lại mật khẩu</div>
							<form action="{{route('web.post_forgot_password')}}" method="POST">
								@csrf
								@include('auth.general.alert')
								<div class="form-group">
								  	<input type="text" class="form-control" placeholder="Nhập Email của bạn" name="email">
								</div>
								{{-- <div class="form-group">
								  	<input type="text" class="form-control" placeholder="Nhập mã Capcha">
								</div> --}}
								<div class="btn-submit">
									<button type="submit" class="btn btn-1">Lấy lại mật khẩu</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection