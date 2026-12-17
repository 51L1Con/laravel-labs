@extends('layouts.app')

@section('title', 'Підбір автозапчастин та контакти — ' . $storeName)

@section('content')
    <h1>Підбір автозапчастин та зворотний зв'язок ({{ $storeName }})</h1>
    <p>Залиште заявку на підбір деталей за VIN-кодом або поставте запитання менеджеру. Гаряча лінія: <strong>{{ $supportPhone }}</strong>.</p>

    <form action="{{ route('landing.submit') }}" method="POST" style="max-width: 500px; margin-top: 20px;">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="name"><strong>Ваше ім'я:</strong></label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
            @error('name')
            <div style="color: red; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="email"><strong>Ваш Email:</strong></label><br>
            <input type="text" id="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 8px; box-sizing: border-box;">
            @error('email')
            <div style="color: red; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="message"><strong>Повідомлення (марка авто, VIN або потрібна деталь):</strong></label><br>
            <textarea id="message" name="message" rows="4" style="width: 100%; padding: 8px; box-sizing: border-box;">{{ old('message') }}</textarea>
            @error('message')
            <div style="color: red; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="padding: 10px 20px; background-color: #222; color: #fff; border: none; cursor: pointer;">
            Надіслати запит
        </button>
    </form>
@endsection
