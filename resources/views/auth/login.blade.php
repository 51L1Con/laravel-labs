@extends('layouts.app')

@section('title', 'Вхід до системи')

@section('content')
    <h1>Вхід до системи</h1>

    <form action="{{ route('login.post') }}" method="POST" style="max-width: 400px;">
        @csrf

        <div style="margin-bottom: 12px;">
            <label><strong>Email:</strong></label><br>
            <input type="email" name="email" value="{{ old('email', 'admin@autoparts.ua') }}" required style="width: 100%; padding: 8px;">
            @error('email') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label><strong>Пароль:</strong></label><br>
            <input type="password" name="password" required style="width: 100%; padding: 8px;">
            @error('password') <div style="color: red; font-size: 13px;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" style="padding: 8px 18px; background: #222; color: #fff; border: none; cursor: pointer;">Увійти</button>
    </form>

    <p style="margin-top: 15px; font-size: 13px; color: #666;">
        Тестовий акаунт: <code>admin@autoparts.ua</code> / <code>password123</code>
    </p>
@endsection
