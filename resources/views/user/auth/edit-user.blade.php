@extends('layouts.web-user.main')
@section('title', 'Edit User')
@section('content')
	<main>
		<div class="block-verify">
			<div class="container">
				<div class="row col-center">
					<div class="col-md-6">
						<div class="block-auth">
							<div class="box">
								<div class="alert-security-2">
									<div class="">
										<div class="content">
											<div class="row">
												<div class="col-md-2 only-pc" style="padding-right: 0;">
													<div class="single-chart">
														<svg viewBox="0 0 36 36" class="circular-chart danger">
															<path class="circle-bg"
															d="M18 2.0845
															a 15.9155 15.9155 0 0 1 0 31.831
															a 15.9155 15.9155 0 0 1 0 -31.831"
															/>
															<path class="circle"
															stroke-dasharray="30, 100"
															d="M18 2.0845
															a 15.9155 15.9155 0 0 1 0 31.831
															a 15.9155 15.9155 0 0 1 0 -31.831"
															/>
															<text x="18" y="20.35" class="percentage">30%</text>
														</svg>
													</div>
												</div>
												<div class="col-md-10">
													<div class="text-1">Mức độ bảo mật tài khoản</div>
													<div class="text-2">
														Tài khoản của bạn hiện tại có thể bị đe dọa bảo mật. Cập nhật ngay để bảo vệ tài khoản tốt nhất.
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="line"></div>
								</div>
								<div class="item">
									<div class="row">
										<div class="col-6"><strong>ID</strong></div>
										<div class="col-6 text-right"><strong>{{Auth::user()->userid}}</strong></div>
									</div>
								</div>
								<div class="item">
									<div class="row">
										<div class="col-6"><strong>Họ tên</strong></div>
										<div class="col-6 text-right"><strong>{{Auth::user()->name}}</strong></div>
									</div>
								</div>
								<div class="item">
									<div class="row">
										<div class="col-6">
											<div><strong>Email</strong></div>
											<div><span class="text-email">{{Auth::user()->email}}</span></div>
										</div>
										<div class="col-6 text-right">
											{{-- <div><a href="#"><span class="text-verify">Xác thực</span><span class="icon"><i class="fas fa-chevron-right"></i></span></a></div> --}}
										</div>
									</div>
								</div>
								<div class="item">
									<div class="row">
										<div class="col-6">
											<div><strong>Số điện thoại</strong></div>
											<div><span class="text-email">{{Auth::user()->phone}}</span></div>
										</div>
										<div class="col-6 text-right">
											<div><a href="{{route('user.save_phone')}}"><span class="text-verify">Cập nhật</span><span class="icon"><i class="fas fa-chevron-right"></i></span></a></div>
										</div>
									</div>
								</div>
								<div class="item">
									<div class="row">
										<div class="col-6">
											<div><strong>Bảo mật cấp 2</strong></div>
											<div><span class="text-phone">Bạn cần nhập số điện thoại</span></div>
										</div>
										<div class="col-6 text-right">
											<div><a href="{{route('user.add_phone_verify')}}"><span class="text-verify">Xác thực</span><span class="icon"><i class="fas fa-chevron-right"></i></span></a></div>
										</div>
									</div>
								</div>
								<div class="item last">
									<div class="row">
										<div class="col-6">
											<div><strong>Đổi mật khẩu</strong></div>
										</div>
										<div class="col-6 text-right">
											<div><a href="{{route('user.change_password')}}"><span class="icon"><i class="fas fa-chevron-right"></i></span></a></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection