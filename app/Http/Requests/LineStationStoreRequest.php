<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesLineStationAssignment;
use App\Models\Line;
use Illuminate\Foundation\Http\FormRequest;

class LineStationStoreRequest extends FormRequest
{
    use ValidatesLineStationAssignment;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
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
            'position_station' => ['required', 'string', 'max:15'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            /** @var Line $line */
            $line = $this->route('line');

            $this->validateLineStationAssignment($validator, $line, 'position_station', 'position_station');
        });
    }

    public function attributes(): array
    {
        return [
            'name' => 'название остановки',
            'position_station' => 'позиция на маршруте',
        ];
    }
}
