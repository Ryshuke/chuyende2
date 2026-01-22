<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Portfolio - @yield('title')</title>
</head>
<body>

<header>
    <h2>Portfolio Cá Nhân</h2>
    <nav>
        <a href="{{ route('portfolio.home') }}">Trang chủ</a> |
        <a href="{{ route('portfolio.projects') }}">Dự án</a> |
        <a href="{{ route('portfolio.contact') }}">Liên hệ</a>
    </nav>
    <hr>
</header>

<main>
    @yield('content')
</main>

<hr>
<footer>
    <p>© 2026 - Portfolio cá nhân</p>
</footer>

</body>
</html>
