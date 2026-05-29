<?php

namespace App\Http\Requests\Concerns;

use App\Models\Line;
use App\Models\Station;
use Illuminate\Validation\Validator;

trait ValidatesLineStationAssignment
{
    protected function validateLineStationAssignment(
        Validator $validator,
        Line $line,
        string $positionField,
        string $capacityErrorField,
        ?int $ignoreStationId = null
    ): void {
        $stationsOnLine = Station::where('line_id', $line->id)
            ->when($ignoreStationId, fn ($query) => $query->whereKeyNot($ignoreStationId))
            ->count();

        if ($stationsOnLine >= 7) {
            $validator->errors()->add($capacityErrorField, 'У линии не может быть больше семи остановок.');
        }

        if (! $this->filled($positionField)) {
            return;
        }

        $positionExists = Station::where('line_id', $line->id)
            ->where('position_station', $this->input($positionField))
            ->when($ignoreStationId, fn ($query) => $query->whereKeyNot($ignoreStationId))
            ->exists();

        if ($positionExists) {
            $validator->errors()->add($positionField, 'Такая позиция уже занята на выбранной линии.');
        }
    }
}
