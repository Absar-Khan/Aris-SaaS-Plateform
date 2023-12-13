<!DOCTYPE html>
<html lang="en">

<head>
    @include('livestockmanagement.layout.partials.head')
</head>

<body>
    @include('livestockmanagement.layout.partials.nav')
    @include('livestockmanagement.layout.partials.header')
    @yield('content')
    @include('livestockmanagement.layout.partials.footer')
    @include('livestockmanagement.layout.partials.footer-scripts')
</body>

</html>
