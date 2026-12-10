@extends('layouts.app')

@section('title', 'Додати автозапчастину')

@section('content')
    <h1>Додати нову автозапчастину</h1>

    <form action="{{ route('parts.store') }}" method="POST" style="max-width: 500px;">
        @csrf

        <div style="margin-bottom: 12px;">
            <label><strong>Назва:</strong></label><br>
            <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: 6px;">
            @error('name') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Артикул (SKU):</strong></label><br>
            <input type="text" name="sku" value="{{ old('sku') }}" style="width: 100%; padding: 6px;">
            @error('sku') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Виробник:</strong></label><br>
            <input type="text" name="brand" value="{{ old('brand') }}" style="width: 100%; padding: 6px;">
            @error('brand') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Ціна (грн):</strong></label><br>
            <input type="text" name="price" value="{{ old('price') }}" style="width: 100%; padding: 6px;">
            @error('price') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Кількість на складі:</strong></label><br>
            <input type="number" name="quantity" value="{{ old('quantity', 0) }}" style="width: 100%; padding: 6px;">
            @error('quantity') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Опис:</strong></label><br>
            <textarea name="description" rows="3" style="width: 100%; padding: 6px;">{{ old('description') }}</textarea>
            @error('description') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" style="padding: 8px 16px; background: #222; color: #fff; border: none; cursor: pointer;">Зберегти</button>
        <a href="{{ route('parts.index') }}" style="margin-left: 10px;">Скасувати</a>
    </form>
@endsection
