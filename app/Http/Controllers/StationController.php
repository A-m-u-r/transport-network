<?php

namespace App\Http\Controllers;

use App\Http\Requests\StationRequest;
use App\Models\Line;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StationController extends Controller
{
    public function index(): View
    {
        return view('stations.index', [
            'stations' => Station::with('line')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('stations.form', [
            'station' => new Station,
            'lines' => Line::orderBy('code')->get(),
        ]);
    }

    public function store(StationRequest $request): RedirectResponse
    {
        Station::create($request->validated());

        return redirect()->route('stations.index')->with('success', 'Остановка создана.');
    }

    public function edit(Station $station): View
    {
        return view('stations.form', [
            'station' => $station,
            'lines' => Line::orderBy('code')->get(),
        ]);
    }

    public function update(StationRequest $request, Station $station): RedirectResponse
    {
        $station->update($request->validated());

        return redirect()->route('stations.index')->with('success', 'Остановка обновлена.');
    }

    public function destroy(Station $station): RedirectResponse
    {
        $station->delete();

        return redirect()->route('stations.index')->with('success', 'Остановка удалена.');
    }
}
