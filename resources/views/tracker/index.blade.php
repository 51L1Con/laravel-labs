@extends('layouts.app')

@section('title', 'Трекер відвідувань та аналітика')

@section('content')
    <h1>Аналітика відвідувань (Трекер активності)</h1>

    <h2>1. Найчастіше переглянуті автозапчастини (ТОП товарів)</h2>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 25px;">
        <thead style="background: #eee;">
        <tr>
            <th>ID запчастини</th>
            <th>Артикул</th>
            <th>Назва запчастини</th>
            <th>Кількість переглядів</th>
        </tr>
        </thead>
        <tbody>
        @forelse($popularParts as $stat)
            <tr>
                <td>{{ $stat->part_id }}</td>
                <td>{{ $stat->part?->sku ?? 'Видалено' }}</td>
                <td>{{ $stat->part?->name ?? 'Запчастина #' . $stat->part_id }}</td>
                <td><strong>{{ $stat->views_count }}</strong></td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Ще не було переглядів окремих запчастин. Відкрийте кілька карток у каталозі.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <h2>2. Кількість звернень до сторінок (маршрутів) системи</h2>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 25px;">
        <thead style="background: #eee;">
        <tr>
            <th>Назва маршруту (route_name)</th>
            <th>HTTP-метод</th>
            <th>Кількість запитів</th>
        </tr>
        </thead>
        <tbody>
        @foreach($routeStats as $route)
            <tr>
                <td><code>{{ $route->route_name }}</code></td>
                <td>{{ $route->method }}</td>
                <td><strong>{{ $route->hits_count }}</strong></td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>3. Журнал усіх відвідувань (таблиця tracker)</h2>
    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff; font-size: 13px;">
        <thead style="background: #eee;">
        <tr>
            <th>ID</th>
            <th>Час</th>
            <th>IP</th>
            <th>Метод</th>
            <th>Маршрут</th>
            <th>URL</th>
            <th>ID товару</th>
            <th>User-Agent</th>
        </tr>
        </thead>
        <tbody>
        @foreach($visits as $visit)
            <tr>
                <td>{{ $visit->id }}</td>
                <td>{{ $visit->created_at->format('d.m.Y H:i:s') }}</td>
                <td>{{ $visit->ip }}</td>
                <td><strong>{{ $visit->method }}</strong></td>
                <td>{{ $visit->route_name }}</td>
                <td>{{ $visit->url }}</td>
                <td>{{ $visit->part_id ?? '—' }}</td>
                <td style="max-width: 220px; word-break: break-all;">{{ $visit->user_agent }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $visits->links() }}
    </div>
@endsection
