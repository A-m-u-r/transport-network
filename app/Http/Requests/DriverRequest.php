<?php

namespace App\Http\Requests;

use App\Models\Driver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DriverRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'vehicle_id' => $this->input('vehicle_id') ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Driver|null $driver */
        $driver = $this->route('driver');

        return [
            'name' => ['required', 'string', 'max:45'],
            'birth_date' => ['required', 'date', 'before:today'],
            'email' => ['required', 'email:rfc', 'max:50', Rule::unique('driver', 'email')->ignore($driver?->id)],
            'phone' => ['required', 'string', 'max:40'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'vehicle_id' => ['nullable', 'integer', Rule::exists('vehicle', 'id')],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $vehicleId = $this->integer('vehicle_id') ?: null;

            if ($vehicleId === null) {
                return;
            }

            /** @var Driver|null $driver */
            $driver = $this->route('driver');
            $vehicleIsBusy = Driver::where('vehicle_id', $vehicleId)
                ->when($driver?->id, fn ($query) => $query->whereKeyNot($driver->id))
                ->exists();

            if ($vehicleIsBusy) {
                $validator->errors()->add('vehicle_id', 'К этому транспортному средству уже прикреплен водитель.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'name' => 'ФИО водителя',
            'birth_date' => 'дата рождения',
            'email' => 'email',
            'phone' => 'телефон',
            'avatar' => 'фото водителя',
            'vehicle_id' => 'транспортное средство',
        ];
    }
}
