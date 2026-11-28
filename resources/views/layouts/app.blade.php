<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Catatan Ery')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">
</head>
<body>
    <header class="nav">
        <a href="{{ route('blog.index') }}" class="brand">&lt;ery<span>/&gt;</span></a>
        <span class="nav-note">Learning in public · Teknik Informatika</span>
    </header>

    <main>@yield('content')</main>

    <footer class="footer">
        <p>© {{ date('Y') }} Febry Dian 23552011111</p>
    </footer>
</body>
</html>
