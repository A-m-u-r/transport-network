<?php

namespace App\Http\Requests;

use App\Enums\TransportType;
use App\Models\Line;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Line|null $line */
        $line = $this->route('line');

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('line', 'code')->ignore($line?->id)],
            'start_time_operation' => ['required', 'date_format:H:i'],
            'end_time_operation' => ['required', 'date_format:H:i'],
            'type' => ['required', Rule::in(TransportType::values())],
            'map' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            /** @var Line|null $line */
            $line = $this->route('line');

            if ($line === null || $this->input('type') === null) {
                return;
            }

            if ($line->type->value !== $this->input('type') && $line->vehicles()->exists()) {
                $validator->errors()->add('type', 'Нельзя менять тип линии, пока к ней привязан транспорт.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'code' => 'код маршрута',
            'start_time_operation' => 'начало работы',
            'end_time_operation' => 'окончание работы',
            'type' => 'тип транспорта',
            'map' => 'карта маршрута',
        ];
    }
}
