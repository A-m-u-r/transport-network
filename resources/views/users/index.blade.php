@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
    <section class="page-heading with-action">
        <div>
            <h1>Пользователи</h1>
            <p>Администраторы системы с доступом к управлению базой.</p>
        </div>
        <a class="button" href="{{ route('users.create') }}">Добавить</a>
    </section>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Имя</th>
                <th>Пол</th>
                <th>Дата рождения</th>
                <th>Email</th>
                <th>Логин</th>
                <th class="actions">Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->gender === 'F' ? 'Женский' : 'Мужской' }}</td>
                    <td>{{ $user->birth_date->format('d.m.Y') }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->login }}</td>
                    <td class="actions">
                        <a href="{{ route('users.edit', $user) }}">Изменить</a>
                        <form action="{{ route('users.destroy', $user) }}" method="post" onsubmit="return confirm('Удалить пользователя?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Пользователи пока не созданы.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
@endsection
