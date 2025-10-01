<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        @include('auth.layout.meta')
        @include('auth.layout.style')
    </head>
    <body>
        @include('auth.layout.header')
        @yield('content')
        @include('auth.layout.footer')
        @include('auth.layout.script')
    </body>
</html>