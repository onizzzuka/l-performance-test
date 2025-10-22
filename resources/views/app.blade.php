<!-- Stored in resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Laravel Performance Test</title>

{{--    @vite(['resources/css/app.css','resources/js/app.js'])--}}

    <style>
        body {
            color: #a1a09a;
        }
    </style>
</head>
<body>
{{--    @include('partials.nav')--}}

    <main class="py-4 background-color: !bg-gray-50">
        @yield('content')
    </main>

    <!-- JS assets -->
{{--    <script src="{{ asset('js/app.js') }}"></script>--}}

</body>
</html>
