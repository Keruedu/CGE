@extends('account.layout.main')
@section('title','Giao diện đã mua')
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
	                    <span>Giao diện đã mua</span>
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
	        <h3 class="page-title"> Giao diện đã mua
	            <small></small>
	        </h3>
	        <div class="row">
				<div class="col-md-12">
					<div class="card">
					    <div class="card-header"><strong>Giao diện đã mua</strong></div>
					    <div class="card-body">
					    	<table id="example" class="table table-striped table-bordered" style="width:100%">
						        <thead>
						            <tr>
						                <th>#</th>
						                <th>Giá mua</th>
						                <th>Hình thức</th>
						                <th>Mô tả</th>
						                <th>Thời gian</th>
						                <th>Tải xuống</th>
						            </tr>
						        </thead>
						        <tbody>
						        	@if(!empty($data))
						        	@php $i = 0; @endphp
						        	@foreach($data as $item)
						        		@php $i++; @endphp
						        		<tr>
						        			<td>{{$i}}</td>
						        			<td>{{number_format($item->value)}}</td>
						        			<td>{{$item->content}}</td>
						        			<td>{{$item->description}}</td>
						        			<td>{{date('Y-m-d H:i:s', strtotime($item->created_at))}}</td>
						        			@php
							        			$link_download = "#";
							        			$id_theme = $item->id_theme;
							        			$row_product = \DB::table('product')->where('id', $id_theme)->first();
							        			if(!empty($row_product)){
							        				$link_download = $row_product->link_download;
							        			}
						        			@endphp
						        			<td><a target="_blank" href="{{$link_download}}"><button class="btn btn-success">Tải</button></a></td>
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