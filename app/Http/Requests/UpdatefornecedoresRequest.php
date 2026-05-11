<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatefornecedoresRequest extends FormRequest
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

        if ($this->has('cnpj')) {
            $dadosLimpos['cnpj'] = preg_replace('/[^0-9]/', '', $this->cnpj);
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
            'cnpj' => 'required|unique:fornecedores,cnpj', 
            'telefone' => 'required|string|min:10|max:11',
        ];
    }
}
