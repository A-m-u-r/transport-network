@extends('layouts.app')

@section('title', $driver->exists ? 'Редактировать водителя' : 'Добавить водителя')

@section('content')
    <section class="page-heading">
        <h1>{{ $driver->exists ? 'Редактировать водителя' : 'Добавить водителя' }}</h1>
        <p>В списке транспорта отображаются только свободные транспортные средства.</p>
    </section>

    <div class="form">
        <form action="{{ $driver->exists ? route('drivers.update', $driver) : route('drivers.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if ($driver->exists)
                @method('PUT')
            @endif

            <div @class(['row', 'error' => $errors->has('name')])>
                <label for="name">ФИО <span class="required">*</span></label>
                <input id="name" name="name" type="text" maxlength="45" value="{{ old('name', $driver->name) }}" required>
                @error('name') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('birth_date')])>
                <label for="birth_date">Дата рождения <span class="required">*</span></label>
                <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $driver->birth_date?->format('Y-m-d')) }}" required>
                @error('birth_date') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('email')])>
                <label for="email">Email <span class="required">*</span></label>
                <input id="email" name="email" type="email" maxlength="50" value="{{ old('email', $driver->email) }}" required>
                @error('email') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('phone')])>
                <label for="phone">Телефон <span class="required">*</span></label>
                <input id="phone" name="phone" type="text" maxlength="40" value="{{ old('phone', $driver->phone) }}" required>
                @error('phone') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('vehicle_id')])>
                <label for="vehicle_id">Транспортное средство</label>
                <select id="vehicle_id" name="vehicle_id">
                    <option value="">Без транспорта</option>
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" @selected((string) old('vehicle_id', $driver->vehicle_id) === (string) $vehicle->id)>
                            {{ $vehicle->name }} ({{ $vehicle->type->label() }}{{ $vehicle->line ? ', '.$vehicle->line->code : ', без маршрута' }})
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('avatar')])>
                <label for="avatar">Фото</label>
                <input id="avatar" name="avatar" type="file" accept="image/*">
                @if ($driver->avatar)
                    <p class="hint">Текущий файл: <a href="{{ Storage::url($driver->avatar) }}" target="_blank">открыть</a></p>
                @endif
                @error('avatar') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div class="row buttons">
                <button type="submit">Сохранить</button>
                <a class="button secondary" href="{{ route('drivers.index') }}">Отмена</a>
            </div>
        </form>
    </div>
@endsection
