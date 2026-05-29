<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        /** @var User|null $user */
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:50'],
            'gender' => ['required', Rule::in(['M', 'F'])],
            'birth_date' => ['required', 'date', 'before:today'],
            'email' => ['required', 'email:rfc', 'max:50', Rule::unique('user', 'email')->ignore($user?->id)],
            'login' => ['required', 'string', 'max:40', Rule::unique('user', 'login')->ignore($user?->id)],
            'password' => [$user === null ? 'required' : 'nullable', 'string', 'min:6', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'имя пользователя',
            'gender' => 'пол',
            'birth_date' => 'дата рождения',
            'email' => 'email',
            'login' => 'логин',
            'password' => 'пароль',
        ];
    }
}
