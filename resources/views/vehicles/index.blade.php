@extends('layouts.app')

@section('title', 'Транспортные средства')

@section('content')
    <section class="page-heading with-action">
        <div>
            <h1>Транспортные средства</h1>
            <p>Транспорт привязывается к одной линии и должен совпадать с ней по типу.</p>
        </div>
        <a class="button" href="{{ route('vehicles.create') }}">Добавить</a>
    </section>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Название</th>
                <th>Вместимость</th>
                <th>Тип</th>
                <th>Маршрут</th>
                <th>Водитель</th>
                <th class="actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($vehicles as $vehicle)
                <tr>
                    <td>{{ $vehicle->name }}</td>
                    <td>{{ $vehicle->capacity }}</td>
                    <td>{{ $vehicle->type->label() }}</td>
                    <td>{{ $vehicle->line?->code ?? 'Не привязан' }}</td>
                    <td>{{ $vehicle->driver?->name ?? 'Не назначен' }}</td>
                    <td class="actions">
                        <a href="{{ route('vehicles.edit', $vehicle) }}">Изменить</a>
                        <form action="{{ route('vehicles.destroy', $vehicle) }}" method="post" onsubmit="return confirm('Удалить транспортное средство?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Транспорт пока не создан.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $vehicles->links() }}
@endsection
