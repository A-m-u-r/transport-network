@extends('layouts.app')

@section('title', 'Маршруты')

@section('content')
    <section class="page-heading with-action">
        <div>
            <h1>Маршруты</h1>
            <p>Линии для одного вида транспорта с картой и временем работы.</p>
        </div>
        <a class="button" href="{{ route('lines.create') }}">Добавить</a>
    </section>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Код</th>
                <th>Тип</th>
                <th>Время работы</th>
                <th>Остановки</th>
                <th>Транспорт</th>
                <th>Карта</th>
                <th class="actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($lines as $line)
                <tr>
                    <td>{{ $line->code }}</td>
                    <td>{{ $line->type->label() }}</td>
                    <td>{{ substr($line->start_time_operation, 0, 5) }} - {{ substr($line->end_time_operation, 0, 5) }}</td>
                    <td>{{ $line->stations_count }} / 7</td>
                    <td>{{ $line->vehicles_count }} / 10</td>
                    <td>
                        @if ($line->map)
                            <a href="{{ Storage::url($line->map) }}" target="_blank">Открыть</a>
                        @else
                            Не загружена
                        @endif
                    </td>
                    <td class="actions">
                        <a href="{{ route('lines.stations.edit', $line) }}">Остановки</a>
                        <a href="{{ route('lines.edit', $line) }}">Изменить</a>
                        <form action="{{ route('lines.destroy', $line) }}" method="post" onsubmit="return confirm('Удалить маршрут?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Маршруты пока не созданы.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $lines->links() }}
@endsection
