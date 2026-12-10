<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Магазин автозапчастин')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        nav { background-color: #222; padding: 15px; }
        nav a { color: white; text-decoration: none; margin-right: 15px; }
        nav a:hover { text-decoration: underline; }
        main { padding: 20px; min-height: 400px; }
        footer { background-color: #eee; padding: 15px; border-top: 1px solid #ccc; font-size: 14px; }
    </style>
</head>
<body>
<nav>
    <a href="{{ url('/') }}">Головна</a>
    <a href="{{ route('parts.index') }}">Каталог автозапчастин</a>
    <a href="{{ route('landing.index') }}">Контакти та підбір</a>
    <a href="{{ route('tracker.index') }}">Аналітика (Трекер)</a>
</nav>

<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} Інтернет-магазин автозапчастин «AutoParts» (Лабораторний практикум студента РЕ-31 Костенкова Сильвестра) | Тел: +38 (044) 123-45-67
</footer>
</body>
</html>
