<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Line;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'counts' => [
                'Маршруты' => Line::count(),
                'Остановки' => Station::count(),
                'Транспорт' => Vehicle::count(),
                'Водители' => Driver::count(),
                'Пользователи' => User::count(),
            ],
        ]);
    }
}
