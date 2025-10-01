@if(session('success'))
<div class="alert alert-success">
    <span>{{ session('success') }}</span>
</div>
@endif
@if(session('fail'))
<div class="alert alert-danger">
    <span>{{ session('fail') }}</span>
</div>
@endif

@if (count($errors) > 0)
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif