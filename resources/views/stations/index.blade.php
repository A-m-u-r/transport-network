@extends('layouts.app')

@section('title', 'Остановки')

@section('content')
    <section class="page-heading with-action">
        <div>
            <h1>Остановки</h1>
            <p>Остановка может быть привязана только к одной линии.</p>
        </div>
        <a class="button" href="{{ route('stations.create') }}">Добавить</a>
    </section>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Название</th>
                <th>Позиция</th>
                <th>Маршрут</th>
                <th class="actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($stations as $station)
                <tr>
                    <td>{{ $station->name }}</td>
                    <td>{{ $station->position_station ?? 'Не указана' }}</td>
                    <td>{{ $station->line?->code ?? 'Не привязана' }}</td>
                    <td class="actions">
                        <a href="{{ route('stations.edit', $station) }}">Изменить</a>
                        <form action="{{ route('stations.destroy', $station) }}" method="post" onsubmit="return confirm('Удалить остановку?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Остановки пока не созданы.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $stations->links() }}
@endsection
