@extends('auth.layout.main')
@section('title','Mật khẩu mới')
@section('keywords','')
@section('description','')
@section('content')
	<main>
		<div class="container">
			<div class="row col-center">
				<div class="col-md-5">
					<div class="block-auth">
						<div class="box">
							<div class="title">Mật khẩu mới</div>
							<form action="{{route('web.post_new_password',['token'=>$token])}}" method="POST">
								@csrf
								@include('auth.general.alert')
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Mật khẩu mới"  name="password">
								</div>
								<div class="form-group">
								  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu mới" name="confirm-password">
								</div>
								<div class="btn-submit">
									<button type="submit" class="btn btn-2">Cập nhật</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection