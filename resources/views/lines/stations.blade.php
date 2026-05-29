@extends('layouts.app')

@section('title', 'Остановки маршрута '.$line->code)

@section('content')
    <section class="page-heading with-action">
        <div>
            <h1>Остановки маршрута {{ $line->code }}</h1>
            <p>{{ $line->type->label() }}. На линии может быть не больше семи остановок, каждая остановка принадлежит только одной линии.</p>
        </div>
        <a class="button secondary" href="{{ route('lines.index') }}">К маршрутам</a>
    </section>

    <div class="route-summary">
        <span>Работа: {{ substr($line->start_time_operation, 0, 5) }} - {{ substr($line->end_time_operation, 0, 5) }}</span>
        <span>Остановки: {{ $line->stations->count() }} / 7</span>
        <span>Транспорт: {{ $line->vehicles_count }} / 10</span>
    </div>

    <h2>Текущие остановки</h2>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Позиция</th>
                <th>Название</th>
                <th class="actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($line->stations as $station)
                <tr>
                    <td>{{ $station->position_station }}</td>
                    <td>{{ $station->name }}</td>
                    <td class="actions">
                        <a href="{{ route('stations.edit', $station) }}">Изменить</a>
                        <form action="{{ route('lines.stations.destroy', [$line, $station]) }}" method="post" onsubmit="return confirm('Отвязать остановку от маршрута?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Отвязать</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">К маршруту пока не привязаны остановки.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($line->stations->count() >= 7)
        <p class="hint-block">Достигнут лимит: у линии уже семь остановок. Чтобы добавить другую остановку, сначала отвяжите одну из текущих.</p>
    @else
        <div class="line-station-panels">
            <section class="form-panel">
                <h2>Создать и привязать</h2>
                <div class="form">
                    <form action="{{ route('lines.stations.store', $line) }}" method="post">
                        @csrf

                        <div @class(['row', 'error' => $errors->has('name')])>
                            <label for="name">Название <span class="required">*</span></label>
                            <input id="name" name="name" type="text" maxlength="80" value="{{ old('name') }}" required>
                            @error('name') <div class="errorMessage">{{ $message }}</div> @enderror
                        </div>

                        <div @class(['row', 'error' => $errors->has('position_station')])>
                            <label for="position_station">Позиция на маршруте <span class="required">*</span></label>
                            <input id="position_station" name="position_station" type="text" maxlength="15" value="{{ old('position_station') }}" required>
                            @error('position_station') <div class="errorMessage">{{ $message }}</div> @enderror
                        </div>

                        <div class="row buttons">
                            <button type="submit">Создать и привязать</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="form-panel">
                <h2>Привязать существующую</h2>

                @if ($availableStations->isEmpty())
                    <p class="hint-block">Свободных остановок нет. Создайте новую остановку в форме слева.</p>
                @else
                    <div class="form">
                        <form action="{{ route('lines.stations.attach', $line) }}" method="post">
                            @csrf

                            <div @class(['row', 'error' => $errors->has('station_id')])>
                                <label for="station_id">Остановка <span class="required">*</span></label>
                                <select id="station_id" name="station_id" required>
                                    <option value="">Выберите остановку</option>
                                    @foreach ($availableStations as $station)
                                        <option value="{{ $station->id }}" @selected((string) old('station_id') === (string) $station->id)>
                                            {{ $station->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('station_id') <div class="errorMessage">{{ $message }}</div> @enderror
                            </div>

                            <div @class(['row', 'error' => $errors->has('attach_position_station')])>
                                <label for="attach_position_station">Позиция на маршруте <span class="required">*</span></label>
                                <input id="attach_position_station" name="attach_position_station" type="text" maxlength="15" value="{{ old('attach_position_station') }}" required>
                                @error('attach_position_station') <div class="errorMessage">{{ $message }}</div> @enderror
                            </div>

                            <div class="row buttons">
                                <button type="submit">Привязать</button>
                            </div>
                        </form>
                    </div>
                @endif
            </section>
        </div>
    @endif
@endsection
