<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('courses.index') }}">LearnBridge Laravel</a>
    <nav>
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>
</header>
<main class="container">
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
