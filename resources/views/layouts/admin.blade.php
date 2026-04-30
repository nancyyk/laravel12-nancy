<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-slate-50">

    <main>
        @yield('content')
    </main>

</body>
</html>
