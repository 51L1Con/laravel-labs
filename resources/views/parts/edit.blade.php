@extends('layouts.app')

@section('title', 'Редагувати автозапчастину')

@section('content')
    <h1>Редагувати: {{ $part->name }}</h1>

    <form action="{{ route('parts.update', $part) }}" method="POST" style="max-width: 500px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 12px;">
            <label><strong>Назва:</strong></label><br>
            <input type="text" name="name" value="{{ old('name', $part->name) }}" style="width: 100%; padding: 6px;">
            @error('name') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Артикул (SKU):</strong></label><br>
            <input type="text" name="sku" value="{{ old('sku', $part->sku) }}" style="width: 100%; padding: 6px;">
            @error('sku') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Виробник:</strong></label><br>
            <input type="text" name="brand" value="{{ old('brand', $part->brand) }}" style="width: 100%; padding: 6px;">
            @error('brand') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Ціна (грн):</strong></label><br>
            <input type="text" name="price" value="{{ old('price', $part->price) }}" style="width: 100%; padding: 6px;">
            @error('price') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Кількість на складі:</strong></label><br>
            <input type="number" name="quantity" value="{{ old('quantity', $part->quantity) }}" style="width: 100%; padding: 6px;">
            @error('quantity') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Постачальники (N:N):</strong></label><br>
            <select name="suppliers[]" class="select2-multiple" multiple="multiple">
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ in_array($supplier->id, $selectedSuppliers) ? 'selected' : '' }}>
                        {{ $supplier->name }} ({{ $supplier->city }})
                    </option>
                @endforeach
            </select>
            @error('suppliers') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
            @error('suppliers.*') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label><strong>Опис:</strong></label><br>
            <textarea name="description" rows="3" style="width: 100%; padding: 6px;">{{ old('description', $part->description) }}</textarea>
            @error('description') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" style="padding: 8px 16px; background: #222; color: #fff; border: none; cursor: pointer;">Оновити</button>
        <a href="{{ route('parts.index') }}" style="margin-left: 10px;">Скасувати</a>
    </form>
@endsection
