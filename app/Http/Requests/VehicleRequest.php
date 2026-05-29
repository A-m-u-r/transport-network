<?php

namespace App\Http\Requests;

use App\Enums\TransportType;
use App\Models\Line;
use App\Models\Vehicle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'line_id' => $this->input('line_id') ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:30'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'type' => ['required', Rule::in(TransportType::values())],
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

            $line = Line::find($lineId);

            if ($line === null) {
                return;
            }

            if ($line->type->value !== $this->input('type')) {
                $validator->errors()->add('line_id', 'К линии можно привязать только транспорт того же типа.');
            }

            /** @var Vehicle|null $vehicle */
            $vehicle = $this->route('vehicle');
            $vehiclesOnLine = Vehicle::where('line_id', $lineId)
                ->when($vehicle?->id, fn ($query) => $query->whereKeyNot($vehicle->id))
                ->count();

            if ($vehiclesOnLine >= 10) {
                $validator->errors()->add('line_id', 'У линии не может быть больше десяти транспортных средств.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'name' => 'название транспорта',
            'capacity' => 'вместимость',
            'type' => 'тип транспорта',
            'line_id' => 'маршрут',
        ];
    }
}
