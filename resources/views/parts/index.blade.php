@extends('layouts.app')

@section('title', 'Каталог автозапчастин')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h1>Каталог автозапчастин ({{ strtoupper($lang) }})</h1>
        <div>
            <a href="{{ route('parts.index', array_merge(request()->query(), ['lang' => 'uk'])) }}" style="padding: 6px 12px; border: 1px solid #222; text-decoration: none; {{ $lang === 'uk' ? 'background:#222;color:#fff;' : 'background:#fff;color:#222;' }}">🇺🇦 UK</a>
            <a href="{{ route('parts.index', array_merge(request()->query(), ['lang' => 'en'])) }}" style="padding: 6px 12px; border: 1px solid #222; text-decoration: none; margin-right: 15px; {{ $lang === 'en' ? 'background:#222;color:#fff;' : 'background:#fff;color:#222;' }}">🇬🇧 EN</a>
            @can('create', App\Models\Part::class)
                <a href="{{ route('parts.create') }}" style="padding: 10px 15px; background: #222; color: #fff; text-decoration: none;">+ Додати запчастину</a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div style="padding: 10px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Форма пошуку, фільтрації та сортування --}}
    <form method="GET" action="{{ route('parts.index') }}" style="background: #f9f9f9; border: 1px solid #ddd; padding: 12px; margin-bottom: 15px; display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;">
        <input type="hidden" name="lang" value="{{ $lang }}">

        <div>
            <label style="font-size: 12px; display: block;"><strong>Пошук (назва, артикул, бренд, постачальник):</strong></label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Наприклад: Bosch або Перова" style="padding: 6px; width: 250px;">
        </div>

        <div>
            <label style="font-size: 12px; display: block;"><strong>Фільтр за постачальником:</strong></label>
            <select name="supplier_id" style="padding: 6px; width: 200px;">
                <option value="">— Усі постачальники —</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ (string) request('supplier_id') === (string) $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="font-size: 12px; display: block;"><strong>Сортування:</strong></label>
            <select name="sort" style="padding: 6px; width: 210px;">
                <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Найновіші</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Ціна: за зростанням</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Ціна: за спаданням</option>
                <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Назва: А–Я</option>
                <option value="suppliers_desc" {{ request('sort') === 'suppliers_desc' ? 'selected' : '' }}>Постачальники: найбільше</option>
                <option value="suppliers_asc" {{ request('sort') === 'suppliers_asc' ? 'selected' : '' }}>Постачальники: найменше</option>
            </select>
        </div>

        <button type="submit" style="padding: 7px 14px; background: #222; color: #fff; border: none; cursor: pointer;">Застосувати</button>
        <a href="{{ route('parts.index', ['lang' => $lang]) }}" style="padding: 7px 12px; background: #e0e0e0; color: #222; text-decoration: none;">Скинути</a>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse; background: #fff; font-size: 14px;">
        <thead style="background: #eee;">
        <tr>
            <th>ID</th>
            <th>Артикул</th>
            <th>Назва</th>
            <th>Виробник</th>
            <th>Ціна (грн)</th>
            <th>К-сть</th>
            <th>Постачальники</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse($parts as $part)
            <tr>
                <td>{{ $part->id }}</td>
                <td><strong>{{ $part->sku }}</strong></td>
                <td>{{ $part->translated('name', $lang) }}</td>
                <td>{{ $part->brand }}</td>
                <td>{{ number_format($part->price, 2, '.', ' ') }}</td>
                <td>{{ $part->quantity }} шт.</td>
                <td>
                    <strong>({{ $part->suppliers_count }})</strong>
                    @if($part->suppliers->isNotEmpty())
                        {{ $part->suppliers->pluck('name')->join(', ') }}
                    @else
                        <span style="color: #888;">Не вказано</span>
                    @endif
                </td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('parts.show', ['part' => $part->id, 'lang' => $lang]) }}">Перегляд</a>
                    @can('update', $part)
                        | <a href="{{ route('parts.edit', $part) }}">Редагувати</a>
                    @endcan
                    @can('delete', $part)
                        | <form action="{{ route('parts.destroy', $part) }}" method="POST" style="display:inline;" onsubmit="return confirm('Видалити цю запчастину?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: red; background: none; border: none; cursor: pointer; padding: 0; text-decoration: underline;">Видалити</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center;">За вашим запитом запчастин не знайдено.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 15px; display: flex; justify-content: space-between; align-items: center;">
        <div>{{ $parts->links() }}</div>
        <div style="font-size: 12px; color: #555;">
            Виконано SQL-запитів (з <code>with()</code>): <strong>{{ $queryCount }}</strong>
        </div>
    </div>
@endsection
