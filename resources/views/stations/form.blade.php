@extends('layouts.app')

@section('title', $station->exists ? 'Редактировать остановку' : 'Добавить остановку')

@section('content')
    <section class="page-heading">
        <h1>{{ $station->exists ? 'Редактировать остановку' : 'Добавить остановку' }}</h1>
        <p>Если маршрут не выбран, остановка остается в базе без привязки.</p>
    </section>

    <div class="form">
        <form action="{{ $station->exists ? route('stations.update', $station) : route('stations.store') }}" method="post">
            @csrf
            @if ($station->exists)
                @method('PUT')
            @endif

            <div @class(['row', 'error' => $errors->has('name')])>
                <label for="name">Название <span class="required">*</span></label>
                <input id="name" name="name" type="text" maxlength="80" value="{{ old('name', $station->name) }}" required>
                @error('name') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('position_station')])>
                <label for="position_station">Позиция на маршруте</label>
                <input id="position_station" name="position_station" type="text" maxlength="15" value="{{ old('position_station', $station->position_station) }}">
                @error('position_station') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div @class(['row', 'error' => $errors->has('line_id')])>
                <label for="line_id">Маршрут</label>
                <select id="line_id" name="line_id">
                    <option value="">Без маршрута</option>
                    @foreach ($lines as $line)
                        <option value="{{ $line->id }}" @selected((string) old('line_id', $station->line_id) === (string) $line->id)>
                            {{ $line->code }} ({{ $line->type->label() }})
                        </option>
                    @endforeach
                </select>
                @error('line_id') <div class="errorMessage">{{ $message }}</div> @enderror
            </div>

            <div class="row buttons">
                <button type="submit">Сохранить</button>
                <a class="button secondary" href="{{ route('stations.index') }}">Отмена</a>
            </div>
        </form>
    </div>
@endsection
