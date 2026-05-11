<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateveiculosRequest extends FormRequest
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

        if ($this->has('placa')) {
            $dadosLimpos['placa'] = preg_replace('/[^A-Za-z0-9]/', '', strtoupper($this->placa));
        }

        if ($this->has('chassi')) {
            $dadosLimpos['chassi'] = preg_replace('/[^0-9]/', '', strtoupper($this->chassi));
        }

        if (!empty($dadosLimpos)) {
            $this->merge($dadosLimpos);
        }
    }
    public function rules()
    {
        return [
            'placa' => 'required|unique:veiculos,placa',
            'chassi' => 'required|unique:veiculos,chassi',
        ];
    }
}
