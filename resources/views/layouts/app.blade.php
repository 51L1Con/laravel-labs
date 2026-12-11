<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Магазин автозапчастин')</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #222; color: #fff; padding: 15px 30px; }
        nav a { color: #fff; text-decoration: none; margin-right: 20px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1000px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        footer { text-align: center; padding: 15px; background-color: #222; color: #aaa; margin-top: 40px; }
    </style>
</head>
<body>
<header>
    <nav>
        <a href="{{ url('/') }}">Головна</a>
        <a href="{{ route('parts.index') }}">Каталог автозапчастин</a>
        <a href="{{ route('landing.index') }}">Контакти та підбір</a>
        <a href="{{ route('tracker.index') }}">Аналітика (Трекер)</a>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} Інтернет-магазин автозапчастин «AutoParts» (Лабораторний практикум студента РЕ-31 Костенкова Сильвестра) | Тел: +38 (044) 123-45-67
</footer>

<script>
    $(document).ready(function() {
        $('.select2-multiple').select2({
            placeholder: 'Оберіть одного або кількох постачальників',
            allowClear: true,
            width: '100%'
        });
    });
</script>
</body>
</html>
