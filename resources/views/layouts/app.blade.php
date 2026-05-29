@php
    $menu = [
        ['route' => 'lines.index', 'resource' => 'lines', 'label' => 'Маршруты', 'icon' => 'src/images/line.png'],
        ['route' => 'stations.index', 'resource' => 'stations', 'label' => 'Остановки', 'icon' => 'src/images/station.png'],
        ['route' => 'vehicles.index', 'resource' => 'vehicles', 'label' => 'Транспорт', 'icon' => 'src/images/vehicle.png'],
        ['route' => 'drivers.index', 'resource' => 'drivers', 'label' => 'Водители', 'icon' => 'src/images/driver.png'],
        ['route' => 'users.index', 'resource' => 'users', 'label' => 'Пользователи', 'icon' => 'src/images/user.png'],
    ];
@endphp
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Городская транспортная сеть')</title>
    <link rel="stylesheet" href="{{ asset('src/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/principal.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/content.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/form.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="container" id="page">
    <a href="{{ route('dashboard') }}" class="header-link" aria-label="Городская транспортная сеть">
        <div id="header">
            <div id="logo">Городская транспортная сеть</div>
        </div>
    </a>

    <div id="mainmenu">
        <ul>
            @foreach ($menu as $item)
                <li @class(['active' => request()->is($item['resource'].'*')])>
                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}">
                        <span style="background-image: url({{ asset($item['icon']) }})"></span>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div id="access">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit">Выход</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a>
            @endauth
        </div>
    </div>

    <main id="content">
        @foreach (['success', 'error', 'status'] as $flash)
            @if (session($flash))
                <div @class(['flash-success' => $flash !== 'error', 'flash-error' => $flash === 'error'])>
                    {{ session($flash) }}
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    <div class="clear"></div>

    <div id="footer">
        <ul>
            <li class="sitemap"><a href="{{ route('dashboard') }}">Карта сайта</a></li>
            <li class="copyr"><a href="#">Copyright &copy; {{ date('Y') }} ГТС</a></li>
            <li class="allright"><a href="#">Все права сохранены<br>ГТС</a></li>
        </ul>
    </div>
</div>
</body>
</html>
