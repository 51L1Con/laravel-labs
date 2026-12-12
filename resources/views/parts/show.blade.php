@extends('layouts.app')

@section('title', $part->translated('name', $lang))

@section('content')
    <div style="margin-bottom: 15px;">
        <a href="{{ route('parts.show', ['part' => $part->id, 'lang' => 'uk']) }}" style="padding: 5px 10px; border: 1px solid #222; text-decoration: none; {{ $lang === 'uk' ? 'background:#222;color:#fff;' : 'background:#fff;color:#222;' }}">🇺🇦 UK</a>
        <a href="{{ route('parts.show', ['part' => $part->id, 'lang' => 'en']) }}" style="padding: 5px 10px; border: 1px solid #222; text-decoration: none; {{ $lang === 'en' ? 'background:#222;color:#fff;' : 'background:#fff;color:#222;' }}">🇬🇧 EN</a>
    </div>

    <h1>{{ $part->translated('name', $lang) }} ({{ $part->brand }})</h1>
    <p><strong>Артикул (SKU):</strong> {{ $part->sku }}</p>
    <p><strong>Виробник:</strong> {{ $part->brand }}</p>
    <p><strong>Ціна:</strong> {{ number_format($part->price, 2, '.', ' ') }} грн</p>
    <p><strong>Наявність на складі:</strong> {{ $part->quantity }} шт.</p>
    <p><strong>Опис:</strong> {{ $part->translated('description', $lang) ?: 'Опис відсутній' }}</p>

    <h3>Постачальники цієї автозапчастини:</h3>
    @if($part->suppliers->isNotEmpty())
        <ul>
            @foreach($part->suppliers as $supplier)
                <li><strong>{{ $supplier->name }}</strong> — м. {{ $supplier->city }} ({{ $supplier->phone }})</li>
            @endforeach
        </ul>
    @else
        <p><em>Постачальників поки не призначено.</em></p>
    @endif

    <br>
    <a href="{{ route('parts.edit', $part) }}">Редагувати</a> |
    <a href="{{ route('parts.index', ['lang' => $lang]) }}">Назад до каталогу</a>
@endsection
