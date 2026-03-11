<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title')</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-900">

@include('components.navbar')

<div class="h-1 bg-teal-500"></div>

    @yield('content')

@include('components.footer')

</body>

</html>
