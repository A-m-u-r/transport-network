@extends('layouts.app')

@section('title', $vehicle->exists ? 'Редактировать транспорт' : 'Добавить транспорт')

@section('content')
    <section class="page-heading">
        <h1>{{ $vehicle->exists ? 'Редактировать транспорт' : 'Добавить транспорт' }}</h1>
        <p>К маршруту можно привязать только транспорт того же типа.</p>
    </section>

    <div class="form">
        <form action="{{ $vehicle->exists ? route('vehicles.update', $vehicle) : route('vehicles.store') }}" method="post">
            @csrf
            @if ($vehicle->exists)
                @method('PUT')
            @endif

            <div @class(['row', 'error' => $errors->has('name')])>
                <label for="name">Название <span class="required">*</span></label>
                <input id="name" name="name" type="text" maxlength="30" value="{{ old('name', $vehicle->name) }}" required>
                @error('name') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('capacity')])>
                <label for="capacity">Вместимость <span class="required">*</span></label>
                <input id="capacity" name="capacity" type="number" min="1" max="1000" value="{{ old('capacity', $vehicle->capacity) }}" required>
                @error('capacity') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('type')])>
                <label for="type">Тип <span class="required">*</span></label>
                <select id="type" name="type" required>
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $vehicle->exists ? $vehicle->type->value : '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('line_id')])>
                <label for="line_id">Маршрут</label>
                <select id="line_id" name="line_id">
                    <option value="">Без маршрута</option>
                    @foreach ($lines as $line)
                        <option value="{{ $line->id }}" @selected((string) old('line_id', $vehicle->line_id) === (string) $line->id)>
                            {{ $line->code }} ({{ $line->type->label() }})
                        </option>
                    @endforeach
                </select>
                @error('line_id') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div class="row buttons">
                <button type="submit">Сохранить</button>
                <a class="button secondary" href="{{ route('vehicles.index') }}">Отмена</a>
            </div>
        </form>
    </div>
@endsection
