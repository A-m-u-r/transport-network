@extends('layouts.app')

@section('title', 'Водители')

@section('content')
    <section class="page-heading with-action">
        <div>
            <h1>Водители</h1>
            <p>Водитель универсален и прикрепляется только к одному транспортному средству.</p>
        </div>
        <a class="button" href="{{ route('drivers.create') }}">Добавить</a>
    </section>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Фото</th>
                <th>ФИО</th>
                <th>Дата рождения</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Транспорт</th>
                <th class="actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($drivers as $driver)
                <tr>
                    <td>
                        @if ($driver->avatar)
                            <img class="avatar" src="{{ Storage::url($driver->avatar) }}" alt="">
                        @else
                            Нет фото
                        @endif
                    </td>
                    <td>{{ $driver->name }}</td>
                    <td>{{ $driver->birth_date->format('d.m.Y') }}</td>
                    <td>{{ $driver->email }}</td>
                    <td>{{ $driver->phone }}</td>
                    <td>
                        @if ($driver->vehicle)
                            {{ $driver->vehicle->name }} ({{ $driver->vehicle->type->label() }}{{ $driver->vehicle->line ? ', '.$driver->vehicle->line->code : '' }})
                        @else
                            Не прикреплен
                        @endif
                    </td>
                    <td class="actions">
                        <a href="{{ route('drivers.edit', $driver) }}">Изменить</a>
                        <form action="{{ route('drivers.destroy', $driver) }}" method="post" onsubmit="return confirm('Удалить водителя?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Водители пока не созданы.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $drivers->links() }}
@endsection
