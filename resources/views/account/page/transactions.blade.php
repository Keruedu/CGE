@extends('account.layout.main')
@section('title','Lịch sử giao dịch')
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
	                    <span>Lịch sử giao dịch</span>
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
	        <h3 class="page-title"> Lịch sử giao dịch
	            <small></small>
	        </h3>
	        <div class="row">
				<div class="col-md-12">
					<div class="card">
					    <div class="card-header"><strong>Lịch sử giao dịch</strong></div>
					    <div class="card-body">
					    	<table id="example" class="table table-striped table-bordered" style="width:100%">
						        <thead>
						            <tr>
						                <th>#</th>
						                <th>Số tiền</th>
						                <th>Hình thức</th>
						                <th>Mô tả</th>
						                <th>Trạng thái</th>
						                <th>Thời gian</th>
						            </tr>
						        </thead>
						        <tbody>
						        	@if(!empty($data))
						        	@php $i = 0; @endphp
						        	@foreach($data as $item)
						        		@php $i++; @endphp
						        		@php
						        			$str_status = '';
						        			if($item->proccess == 1){
						        				$str_status = "<span class='text-success'>Thành công</span>";
						        			}
						        			if($item->proccess == 2){
						        				$str_status = "<span class='text-warning'>Đang xử lý</span>";
						        			}
						        			if($item->proccess == 3){
						        				$str_status = "<span class='text-danger'>Thất bại</span>";
						        			}
						        		@endphp
						        		<tr>
						        			<td>{{$i}}</td>
						        			<td>@if($item->status == 1) + @else - @endif {{number_format($item->value)}}</td>
						        			<td>{{$item->content}}</td>
						        			<td>{{$item->description}}</td>
						        			<td><b>{!!$str_status!!}</b></td>
						        			<td>{{date('Y-m-d H:i:s', strtotime($item->created_at))}}</td>
						        		</tr>
						        	@endforeach
						        	@endif
						        </tbody>
						    </table>
					    </div>

					 </div>
				</div>
			</div>
	        <div class="clearfix"></div>
	    </div>
	    <!-- END CONTENT BODY -->
	</div>
@endsection
@section('script')
	<script>
		$(document).ready(function() {
		    $('#example').DataTable({
		    	'order':[ 0, 'desc' ]
		    });
		} );
	</script>
@endsection