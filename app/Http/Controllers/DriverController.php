<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverRequest;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        return view('drivers.index', [
            'drivers' => Driver::with('vehicle.line')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('drivers.form', [
            'driver' => new Driver,
            'vehicles' => $this->availableVehicles(),
        ]);
    }

    public function store(DriverRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('driver-avatars', 'public');
        }

        Driver::create($data);

        return redirect()->route('drivers.index')->with('success', 'Водитель создан.');
    }

    public function edit(Driver $driver): View
    {
        return view('drivers.form', [
            'driver' => $driver,
            'vehicles' => $this->availableVehicles($driver),
        ]);
    }

    public function update(DriverRequest $request, Driver $driver): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($driver->avatar !== null) {
                Storage::disk('public')->delete($driver->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('driver-avatars', 'public');
        }

        $driver->update($data);

        return redirect()->route('drivers.index')->with('success', 'Водитель обновлен.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        if ($driver->avatar !== null) {
            Storage::disk('public')->delete($driver->avatar);
        }

        $driver->delete();

        return redirect()->route('drivers.index')->with('success', 'Водитель удален.');
    }

    private function availableVehicles(?Driver $driver = null)
    {
        return Vehicle::with('line')
            ->whereDoesntHave('driver', function ($query) use ($driver): void {
                $query->when($driver?->id, fn ($query) => $query->whereKeyNot($driver->id));
            })
            ->orderBy('type')
            ->orderBy('name')
            ->get();
    }
}
