<?php

namespace App\Http\Controllers;

use App\Enums\TransportType;
use App\Http\Requests\LineRequest;
use App\Models\Line;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LineController extends Controller
{
    public function index(): View
    {
        return view('lines.index', [
            'lines' => Line::withCount(['stations', 'vehicles'])->orderBy('code')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('lines.form', [
            'line' => new Line,
            'types' => TransportType::options(),
        ]);
    }

    public function store(LineRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('map')) {
            $data['map'] = $request->file('map')->store('line-maps', 'public');
        }

        Line::create($data);

        return redirect()->route('lines.index')->with('success', 'Маршрут создан.');
    }

    public function edit(Line $line): View
    {
        return view('lines.form', [
            'line' => $line,
            'types' => TransportType::options(),
        ]);
    }

    public function update(LineRequest $request, Line $line): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('map')) {
            if ($line->map !== null) {
                Storage::disk('public')->delete($line->map);
            }

            $data['map'] = $request->file('map')->store('line-maps', 'public');
        }

        $line->update($data);

        return redirect()->route('lines.index')->with('success', 'Маршрут обновлен.');
    }

    public function destroy(Line $line): RedirectResponse
    {
        if ($line->map !== null) {
            Storage::disk('public')->delete($line->map);
        }

        $line->delete();

        return redirect()->route('lines.index')->with('success', 'Маршрут удален. Остановки и транспорт остались в базе без привязки.');
    }
}
