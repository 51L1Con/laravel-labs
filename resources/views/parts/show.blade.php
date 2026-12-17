@extends('layouts.app')

@section('title', $part->name)

@section('content')
    <h1>{{ $part->name }} ({{ $part->brand }})</h1>
    <p><strong>Артикул (SKU):</strong> {{ $part->sku }}</p>
    <p><strong>Виробник:</strong> {{ $part->brand }}</p>
    <p><strong>Ціна:</strong> {{ number_format($part->price, 2, '.', ' ') }} грн</p>
    <p><strong>Наявність на складі:</strong> {{ $part->quantity }} шт.</p>
    <p><strong>Опис:</strong> {{ $part->description ?: 'Опис відсутній' }}</p>
    <br>
    <a href="{{ route('parts.edit', $part) }}">Редагувати</a> |
    <a href="{{ route('parts.index') }}">Назад до каталогу</a>
@endsection
