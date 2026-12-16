<?php

namespace App\Http\Requests;

use App\Models\AppDatabase;
use App\Support\DatabaseDrivers;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AppDatabaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('admin');
    }

    public function rules(): array
    {
        return [
            'driver' => ['required', Rule::in(array_keys(DatabaseDrivers::available()))],
            // mesmas regras do gwdb: o nome vira database e usuário (usuário MariaDB tem no máximo 32 caracteres)
            'name' => [
                'required', 'string', 'max:32', 'regex:/^[a-zA-Z][a-zA-Z0-9_]*$/',
                Rule::unique(AppDatabase::class, 'name')->where('driver', $this->input('driver')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'O nome deve começar com uma letra e conter apenas letras, números e _.',
            'name.unique' => 'Já existe um banco com este nome neste servidor.',
            'driver.in' => 'Tipo de banco não disponível.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome do banco',
            'driver' => 'tipo de banco',
        ];
    }
}
