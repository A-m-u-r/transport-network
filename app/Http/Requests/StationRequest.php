<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesLineStationAssignment;
use App\Models\Line;
use App\Models\Station;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StationRequest extends FormRequest
{
    use ValidatesLineStationAssignment;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'line_id' => $this->input('line_id') ?: null,
            'position_station' => $this->input('position_station') ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'position_station' => ['nullable', 'string', 'max:15'],
            'line_id' => ['nullable', 'integer', Rule::exists('line', 'id')],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $lineId = $this->integer('line_id') ?: null;

            if ($lineId === null) {
                return;
            }

            /** @var Station|null $station */
            $station = $this->route('station');
            $stationId = $station?->id;

            $line = Line::find($lineId);

            if ($line === null) {
                return;
            }

            $this->validateLineStationAssignment($validator, $line, 'position_station', 'line_id', $stationId);
        });
    }

    public function attributes(): array
    {
        return [
            'name' => 'название остановки',
            'position_station' => 'позиция на маршруте',
            'line_id' => 'маршрут',
        ];
    }
}
