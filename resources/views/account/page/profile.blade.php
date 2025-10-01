@extends('account.layout.main')
@section('title','Thông tin cá nhân')
@section('keywords','')
@section('description','')
@section('content')
	<div class="page-content-wrapper">
	    <!-- BEGIN CONTENT BODY -->
	    <div class="page-content">
	        <!-- BEGIN PAGE HEADER-->
	        <!-- BEGIN PAGE BAR -->
	        <div class="page-bar">
	            <ul class="page-breadcrumb">
	                <li>
	                    <a href="#">Home</a>
	                    <i class="fa fa-circle"></i>
	                </li>
	                <li>
	                    <span>Thông tin cá nhân</span>
	                </li>
	            </ul>
	            <div class="page-toolbar">
	                <div id="dashboard-report-range" class="pull-right tooltips btn btn-sm" data-container="body" data-placement="bottom" data-original-title="Change dashboard date range">
	                    <i class="icon-calendar"></i>&nbsp;
	                    <span class="thin uppercase hidden-xs"></span>&nbsp;
	                    <i class="fa fa-angle-down"></i>
	                </div>
	            </div>
	        </div>
	        <!-- END PAGE BAR -->
	        <!-- BEGIN PAGE TITLE-->
	        <h3 class="page-title"> Thông tin cá nhân
	            <small></small>
	        </h3>
	        <div class="row">
				<div class="col-md-12">
					<div class="card">
						@include('web.page.general.alert-status')
					    <div class="card-header"><strong>Thông tin tài khoản</strong></div>
					    <div class="card-body">
					    	<form action="{{route('user.post_change_info')}}" method="POST">
					    		@csrf
						    	<div class="row">
						    		<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Họ và Tên:</label>
										  	<input type="text" class="form-control" placeholder="Họ và Tên" name="name" value="{{Auth::user()->name}}">
										</div>
						    		</div>	
						    		<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Email:</label>
										  	<input type="text" class="form-control" placeholder="Email" name="email" value="{{Auth::user()->email}}" readonly="readonly">
										</div>
						    		</div>
						    		<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Điện thoại:</label>
										  	<input type="text" class="form-control" placeholder="Điện thoại" name="phone" value="{{Auth::user()->phone}}">
										</div>
						    		</div>
						    	</div>
					    		<div class="row">
					    			<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Thanh toán (Số tài khoản Vietcombank):</label>
										  	<input type="text" class="form-control" placeholder="Số tài khoản Vietcombank" name="acc_vcb" value="{{Auth::user()->acc_vcb}}">
										</div>
						    		</div>
						    		<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Thanh toán (Số điện thoại ví Momo):</label>
										  	<input type="text" class="form-control" placeholder="Số điện thoại ví Momo" name="acc_momo" value="{{Auth::user()->acc_momo}}">
										</div>
						    		</div>
					    		</div>
								<button type="submit" class="btn btn-primary">Cập nhật</button>
							</form>
					    </div> 

					    <div class="card-header"><strong>Đổi mật khẩu</strong></div>
					    <div class="card-body">
					    	<form action="{{route('user.post_change_password')}}" method="POST">
					    		@csrf
						    	<div class="row">
					    			<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Mật khẩu cũ:</label>
										  	<input type="password" class="form-control" placeholder="Mật khẩu cũ" name="old_password">
										</div>
						    		</div>
					    		</div>
						    	<div class="row">
					    			<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Mật khẩu mới:</label>
										  	<input type="password" class="form-control" placeholder="Mật khẩu mới" name="new_password">
										</div>
						    		</div>
						    		<div class="col-md-6">
						    			<div class="form-group">
										  	<label>Nhập lại mật khẩu mới:</label>
										  	<input type="password" class="form-control" placeholder="Nhập lại mật khẩu mới" name="confirm_new_password">
										</div>
						    		</div>
					    		</div>
					    		<button type="submit" class="btn btn-primary">Cập nhật</button>
				    		</form>
					    </div> 
					 </div>
				</div>
			</div>
	        <div class="clearfix"></div>
	    </div>
	    <!-- END CONTENT BODY -->
	</div>
@endsection