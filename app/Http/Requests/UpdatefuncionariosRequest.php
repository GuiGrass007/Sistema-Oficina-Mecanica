<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatefuncionariosRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $dadosLimpos = [];

        if ($this->has('cpf')) {
            $dadosLimpos['cpf'] = preg_replace('/[^0-9]/', '', $this->cpf);
        }

        if ($this->has('telefone')) {
            $dadosLimpos['telefone'] = preg_replace('/[^0-9]/', '', $this->telefone);
        }

        if (!empty($dadosLimpos)) {
            $this->merge($dadosLimpos);
        }
    }
    public function rules()
    {
        return [
            'cpf' => 'required|unique:funcionarios,cpf', 
            'telefone' => 'required|string|min:10|max:11',
        ];
    }
}
