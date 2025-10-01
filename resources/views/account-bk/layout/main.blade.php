<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        @include('account.layout.meta')
        @include('account.layout.style')
    </head>
    <body>
        @include('account.layout.header')
        @yield('content')
        @include('account.layout.footer')
        @include('account.layout.script')
    </body>
</html>