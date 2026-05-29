<?php

namespace App\Http\Controllers;

use App\Http\Requests\LineStationAttachRequest;
use App\Http\Requests\LineStationStoreRequest;
use App\Models\Line;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LineStationController extends Controller
{
    public function edit(Line $line): View
    {
        $line->load([
            'stations' => fn ($query) => $query->orderBy('position_station')->orderBy('name'),
        ])->loadCount('vehicles');

        return view('lines.stations', [
            'line' => $line,
            'availableStations' => Station::whereNull('line_id')->orderBy('name')->get(),
        ]);
    }

    public function store(LineStationStoreRequest $request, Line $line): RedirectResponse
    {
        $line->stations()->create($request->validated());

        return redirect()
            ->route('lines.stations.edit', $line)
            ->with('success', 'Остановка создана и привязана к маршруту.');
    }

    public function attach(LineStationAttachRequest $request, Line $line): RedirectResponse
    {
        Station::whereKey($request->integer('station_id'))
            ->whereNull('line_id')
            ->firstOrFail()
            ->update([
                'line_id' => $line->id,
                'position_station' => $request->input('attach_position_station'),
            ]);

        return redirect()
            ->route('lines.stations.edit', $line)
            ->with('success', 'Остановка привязана к маршруту.');
    }

    public function destroy(Line $line, Station $station): RedirectResponse
    {
        abort_unless($station->line_id === $line->id, 404);

        $station->update([
            'line_id' => null,
            'position_station' => null,
        ]);

        return redirect()
            ->route('lines.stations.edit', $line)
            ->with('success', 'Остановка отвязана от маршрута и осталась в базе.');
    }
}
