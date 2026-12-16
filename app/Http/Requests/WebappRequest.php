<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Webapp;

class WebappRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                Rule::unique(Webapp::class, 'name')->ignore($this->route('webapp'))
            ],
            'justificativa' => 'required',
            'image_id' => 'required|integer|exists:images,id',
            'version' => 'required'
        ];
    }

    public function messages(){
        return [
            'name.required' => 'O domínio é obrigatório.',
            'name.unique' => 'Este nome já está em uso.',
            'justificativa.required' => 'A justificativa é obrigatória.',
            'image_id' => 'A imagem do app é obrigatória.',
            'image_id.exists' => 'A imagem informada não existe',
            'version.required' => 'A versão da imagem é obrigatória.'
        ];
    }

}
