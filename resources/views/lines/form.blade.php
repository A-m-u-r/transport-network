@extends('layouts.app')

@section('title', $line->exists ? 'Редактировать маршрут' : 'Добавить маршрут')

@section('content')
    <section class="page-heading">
        <h1>{{ $line->exists ? 'Редактировать маршрут' : 'Добавить маршрут' }}</h1>
        <p>Поля со звездочкой обязательны для заполнения.</p>
    </section>

    <div class="form">
        <form action="{{ $line->exists ? route('lines.update', $line) : route('lines.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @if ($line->exists)
                @method('PUT')
            @endif

            <div @class(['row', 'error' => $errors->has('code')])>
                <label for="code">Код маршрута <span class="required">*</span></label>
                <input id="code" name="code" type="text" maxlength="50" value="{{ old('code', $line->code) }}" required>
                @error('code') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('start_time_operation')])>
                <label for="start_time_operation">Начало работы <span class="required">*</span></label>
                <input id="start_time_operation" name="start_time_operation" type="time" value="{{ old('start_time_operation', $line->exists ? substr($line->start_time_operation, 0, 5) : '') }}" required>
                @error('start_time_operation') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('end_time_operation')])>
                <label for="end_time_operation">Окончание работы <span class="required">*</span></label>
                <input id="end_time_operation" name="end_time_operation" type="time" value="{{ old('end_time_operation', $line->exists ? substr($line->end_time_operation, 0, 5) : '') }}" required>
                @error('end_time_operation') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('type')])>
                <label for="type">Тип транспорта <span class="required">*</span></label>
                <select id="type" name="type" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $line->exists ? $line->type->value : '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('map')])>
                <label for="map">Карта маршрута</label>
                <input id="map" name="map" type="file" accept="image/*">
                @if ($line->map)
                    <p class="hint">Текущий файл: <a href="{{ Storage::url($line->map) }}" target="_blank">открыть</a></p>
                @endif
                @error('map') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div class="row buttons">
                <button type="submit">Сохранить</button>
                <a class="button secondary" href="{{ route('lines.index') }}">Отмена</a>
            </div>
        </form>
    </div>
@endsection
