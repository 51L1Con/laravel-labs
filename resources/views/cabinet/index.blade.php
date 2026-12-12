@extends('layouts.app')

@section('title', 'Електронний кабінет')

@section('content')
    <h1>Електронний кабінет</h1>

    <div style="background: #f9f9f9; border: 1px solid #ddd; padding: 15px; margin-bottom: 20px;">
        <p><strong>Користувач:</strong> {{ $user->name }} ({{ $user->email }})</p>
        <p><strong>Роль:</strong> {{ $roles->join(', ') ?: 'без ролі' }}</p>
        <p><strong>Дозволи (permissions):</strong>
            @forelse($permissions as $perm)
                <code style="background: #e8e8e8; padding: 2px 6px; margin-right: 5px;">{{ $perm }}</code>
            @empty
                <em>Лише перегляд публічного каталогу</em>
            @endforelse
        </p>
    </div>

    @role('admin')
    <h2>Панель адміністратора</h2>
    <ul>
        <li>Усього користувачів у системі: <strong>{{ $stats['users_count'] }}</strong></li>
        <li>Усього запчастин у каталозі: <strong>{{ $stats['parts_count'] }}</strong></li>
        <li>Усього зафіксованих відвідувань у трекері: <strong>{{ $stats['visits_count'] }}</strong></li>
    </ul>
    <p>
        <a href="{{ route('tracker.index') }}">Перейти до аналітики (Трекер)</a> |
        <a href="{{ route('parts.create') }}">Додати запчастину</a>
    </p>
    @endrole

    @role('manager')
    <h2>Панель менеджера каталогу</h2>
    <p>Ви можете додавати нові запчастини, а також редагувати й видаляти <strong>лише власні записи</strong>.</p>
    <p><a href="{{ route('parts.create') }}">+ Додати нову запчастину</a></p>

    <h3>Мої запчастини ({{ $myParts->count() }})</h3>
    <ul>
        @forelse($myParts as $part)
            <li>
                <strong>{{ $part->sku }}</strong> — {{ $part->name }}
                (<a href="{{ route('parts.edit', $part) }}">Редагувати</a>)
            </li>
        @empty
            <li>Ви ще не створили жодної запчастини.</li>
        @endforelse
    </ul>
    @endrole

    @role('customer')
    <h2>Кабінет покупця</h2>
    <p>Вам доступний перегляд каталогу автозапчастин, пошук, фільтрація за постачальниками та форма підбору товарів.</p>
    <p>
        <a href="{{ route('parts.index') }}">Перейти до каталогу</a> |
        <a href="{{ route('landing.index') }}">Замовити підбір запчастин</a>
    </p>
    @endrole
@endsection
