@extends('layouts.app')

@section('title', 'Каталог автозапчастин')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Каталог автозапчастин</h1>
        <a href="{{ route('parts.create') }}" style="padding: 10px 15px; background: #222; color: #fff; text-decoration: none;">+ Додати запчастину</a>
    </div>

    @if(session('success'))
        <div style="padding: 10px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff;">
        <thead style="background: #eee;">
        <tr>
            <th>ID</th>
            <th>Артикул</th>
            <th>Назва</th>
            <th>Виробник</th>
            <th>Ціна (грн)</th>
            <th>Кількість</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse($parts as $part)
            <tr>
                <td>{{ $part->id }}</td>
                <td><strong>{{ $part->sku }}</strong></td>
                <td>{{ $part->name }}</td>
                <td>{{ $part->brand }}</td>
                <td>{{ number_format($part->price, 2, '.', ' ') }}</td>
                <td>{{ $part->quantity }} шт.</td>
                <td>
                    <a href="{{ route('parts.show', $part) }}">Перегляд</a> |
                    <a href="{{ route('parts.edit', $part) }}">Редагувати</a> |
                    <form action="{{ route('parts.destroy', $part) }}" method="POST" style="display:inline;" onsubmit="return confirm('Видалити цю запчастину?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: red; background: none; border: none; cursor: pointer; padding: 0; text-decoration: underline;">Видалити</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Запчастин поки немає.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $parts->links() }}
    </div>
@endsection
