<!DOCTYPE html>
<html lang="en">
<head>
	<title>Giao dịch</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<style>
		.pagination {
		   justify-content: center;
		}
		code{
			color: #00f500;
		}
	</style>
</head>
<body>
	<div class="jumbotron text-center">
	  <h1>Giao dịch</h1>
	</div>
	<div class="container">
		@php  
		$sum = \DB::table('users')->sum('balance');
		@endphp
		{{-- <div><h3>Tổng tiền đã nạp: {{number_format($sum)}}</h3></div> --}}
		<div style="padding: 15px;background-color: #000;color: #00f500;font-size: 13px;">
			@if(!empty($data))
			@foreach($data as $item)
			<p>{!!$item->content!!}</p>
			@endforeach
			@endif
		</div>
		<br>
		<div>
		{{ $data->links() }}
		</div>
	</div>

</body>
</html>
