<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateclienteRequest extends FormRequest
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

        if ($this->has('cpf_cnpj')) {
            $dadosLimpos['cpf_cnpj'] = preg_replace('/[^0-9]/', '', $this->cpf_cnpj);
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
            'cpf_cnpj' => 'required|unique:clientes,cpf_cnpj', 
            'telefone' => 'required|string|min:10|max:11',
            'nome' => 'required|string|max:255',
            'email' => 'nullable|email',
        ];
    }
}
