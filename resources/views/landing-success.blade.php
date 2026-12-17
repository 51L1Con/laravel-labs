@extends('layouts.app')

@section('title', 'Запит прийнято — AutoParts')

@section('content')
    <h1>Дякуємо, {{ $validated['name'] }}!</h1>
    <p>Ваш запит на підбір автозапчастин успішно надіслано.</p>
    <p><strong>Контактний email:</strong> {{ $validated['email'] }}</p>
    <p><strong>Текст звернення:</strong> {{ $validated['message'] }}</p>
    <br>
    <a href="{{ route('landing.index') }}">Повернутися на сторінку підбору</a>
@endsection
