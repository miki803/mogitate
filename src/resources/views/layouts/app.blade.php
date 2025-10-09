<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mogitate</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('css')
</head>
<body>
    <header class="title">
        <h1 class="title__inner">mogitate</h1>
    </header>

    <main>
        @yield('content')
        @yield('create')
    </main>

</body>
</html>