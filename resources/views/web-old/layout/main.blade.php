<!doctype html>
<html lang="vi">
<head>
	@include('web.layout.meta')
	@include('web.layout.style')
</head>
<body >
	@include('web.layout.header')
	@yield('content')
	@include('web.layout.footer')
	@include('web.layout.script')
</body>
</html>
