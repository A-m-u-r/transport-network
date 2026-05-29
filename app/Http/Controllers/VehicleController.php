<?php

namespace App\Http\Controllers;

use App\Enums\TransportType;
use App\Http\Requests\VehicleRequest;
use App\Models\Line;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        return view('vehicles.index', [
            'vehicles' => Vehicle::with(['line', 'driver'])->orderBy('type')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('vehicles.form', [
            'vehicle' => new Vehicle,
            'lines' => Line::orderBy('code')->get(),
            'types' => TransportType::options(),
        ]);
    }

    public function store(VehicleRequest $request): RedirectResponse
    {
        Vehicle::create($request->validated());

        return redirect()->route('vehicles.index')->with('success', 'Транспортное средство создано.');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.form', [
            'vehicle' => $vehicle,
            'lines' => Line::orderBy('code')->get(),
            'types' => TransportType::options(),
        ]);
    }

    public function update(VehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        return redirect()->route('vehicles.index')->with('success', 'Транспортное средство обновлено.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Транспортное средство удалено.');
    }
}
