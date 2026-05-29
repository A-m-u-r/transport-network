@extends('layouts.app')

@section('title', $user->exists ? 'Редактировать пользователя' : 'Добавить пользователя')

@section('content')
    <section class="page-heading">
        <h1>{{ $user->exists ? 'Редактировать пользователя' : 'Добавить пользователя' }}</h1>
        <p>{{ $user->exists ? 'Пароль можно оставить пустым, тогда он не изменится.' : 'Новый пользователь сможет войти по указанному логину и паролю.' }}</p>
    </section>

    <div class="form">
        <form action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" method="post">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div @class(['row', 'error' => $errors->has('name')])>
                <label for="name">Имя <span class="required">*</span></label>
                <input id="name" name="name" type="text" maxlength="50" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('gender')])>
                <label for="gender">Пол <span class="required">*</span></label>
                <select id="gender" name="gender" required>
                    <option value="M" @selected(old('gender', $user->gender) === 'M')>Мужской</option>
                    <option value="F" @selected(old('gender', $user->gender) === 'F')>Женский</option>
                </select>
                @error('gender') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('birth_date')])>
                <label for="birth_date">Дата рождения <span class="required">*</span></label>
                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" required>
                @error('birth_date') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('email')])>
                <label for="email">Email <span class="required">*</span></label>
                <input id="email" name="email" type="email" maxlength="50" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('login')])>
                <label for="login">Логин <span class="required">*</span></label>
                <input id="login" name="login" type="text" maxlength="40" value="{{ old('login', $user->login) }}" required>
                @error('login') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('password')])>
                <label for="password">Пароль {{ $user->exists ? '' : '*' }}</label>
                <input id="password" name="password" type="password" @required(! $user->exists)>
                @error('password') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div class="row buttons">
                <button type="submit">Сохранить</button>
                <a class="button secondary" href="{{ route('users.index') }}">Отмена</a>
            </div>
        </form>
    </div>
@endsection
