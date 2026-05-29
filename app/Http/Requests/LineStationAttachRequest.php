<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesLineStationAssignment;
use App\Models\Line;
use App\Models\Station;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LineStationAttachRequest extends FormRequest
{
    use ValidatesLineStationAssignment;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'station_id' => $this->input('station_id') ?: null,
            'attach_position_station' => $this->input('attach_position_station') ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'station_id' => ['required', 'integer', Rule::exists('station', 'id')],
            'attach_position_station' => ['required', 'string', 'max:15'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            /** @var Line $line */
            $line = $this->route('line');
            $station = Station::find($this->integer('station_id'));

            if ($station?->line_id !== null) {
                $validator->errors()->add('station_id', 'Эта остановка уже привязана к линии.');
            }

            $this->validateLineStationAssignment($validator, $line, 'attach_position_station', 'station_id');
        });
    }

    public function attributes(): array
    {
        return [
            'station_id' => 'остановка',
            'attach_position_station' => 'позиция на маршруте',
        ];
    }
}
