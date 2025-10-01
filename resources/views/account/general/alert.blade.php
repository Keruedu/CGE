@if(session('success'))
<div class="alert alert-success">   
	<li>{{ session('success') }}</li>
</div>
@endif
@if(session('fail'))
<div class="alert alert-danger">   
	<li>{{ session('fail') }}</li>
</div>
@endif

@if (count($errors) > 0)
<div class="alert alert-danger">
	@foreach ($errors->all() as $error)
	<li>{{ $error }}</li>
	@endforeach
</div>
@endif