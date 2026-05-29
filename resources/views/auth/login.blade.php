@extends('layouts.app')

@section('title', 'Авторизация')

@section('content')
    <section class="page-heading">
        <h1>Авторизация</h1>
        <p>Доступ к управлению транспортной сетью разрешен только администраторам.</p>
    </section>

    <div class="form auth-form">
        <form action="{{ route('login.store') }}" method="post">
            @csrf

            <div @class(['row', 'error' => $errors->has('login')])>
                <label for="login">Логин <span class="required">*</span></label>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus>
                @error('login')
                    <div class="errorMessage">{{ $message }}</div>
                @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('password')])>
                <label for="password">Пароль <span class="required">*</span></label>
                <input id="password" name="password" type="password" required>
                @error('password')
                    <div class="errorMessage">{{ $message }}</div>
                @enderror
            </div>

            <div class="row buttons">
                <button type="submit">Войти</button>
            </div>
        </form>
    </div>

    <p class="hint-block">Первичный администратор после сидера: <strong>admin</strong> / <strong>admin123</strong>.</p>
@endsection
