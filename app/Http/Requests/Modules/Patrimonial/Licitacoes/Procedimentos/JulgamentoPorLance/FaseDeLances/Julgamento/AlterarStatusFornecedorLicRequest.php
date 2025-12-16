<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AlterarStatusFornecedorLicRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'codigoLic' => 'required|string',
            'fornecedorCnpjLic' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Limpa a formatação
                    $value = preg_replace('/[^0-9]/', '', $value);
                    
                    // Verifica se é um CPF (11 dígitos) ou CNPJ (14 dígitos)
                    if (strlen($value) != 11 && strlen($value) != 14) {
                        $fail(StringHelper::convertToUtf8('O CPF/CNPJ deve conter 11 ou 14 dígitos.'));
                    }
                }
            ],
            'fornecedorCodigoLic' => 'required|string',
            'fornecedorMotivoLic' => 'required|string|min:3',
            'fornecedorRazaoSocialLic' => 'required|string',
            'fornecedorStatusLic' => 'required|string|in:1,2,3',
        ];
    }

    public function messages()
    {
        return [
            'codigoLic.required' => StringHelper::convertToUtf8('O código da licitação é obrigatório.'),
            'codigoLic.string' => StringHelper::convertToUtf8('O código da licitação deve ser um texto válido.'),

            'fornecedorCnpjLic.required' => StringHelper::convertToUtf8('O CPF/CNPJ do fornecedor é obrigatório.'),
            'fornecedorCnpjLic.string' => StringHelper::convertToUtf8('O CPF/CNPJ do fornecedor deve ser um texto válido.'),

            'fornecedorCodigoLic.required' => StringHelper::convertToUtf8('O código do fornecedor é obrigatório.'),
            'fornecedorCodigoLic.string' => StringHelper::convertToUtf8('O código do fornecedor deve ser um texto válido.'),

            'fornecedorMotivoLic.required' => StringHelper::convertToUtf8('O motivo é obrigatório para alterar o status do fornecedor.'),
            'fornecedorMotivoLic.string' => StringHelper::convertToUtf8('O motivo deve ser um texto válido.'),
            'fornecedorMotivoLic.min' => StringHelper::convertToUtf8('O motivo deve conter pelo menos 3 caracteres.'),

            'fornecedorRazaoSocialLic.required' => StringHelper::convertToUtf8('A razão social do fornecedor é obrigatória.'),
            'fornecedorRazaoSocialLic.string' => StringHelper::convertToUtf8('A razão social do fornecedor deve ser um texto válido.'),

            'fornecedorStatusLic.required' => StringHelper::convertToUtf8('O status do fornecedor é obrigatório.'),
            'fornecedorStatusLic.string' => StringHelper::convertToUtf8('O status do fornecedor deve ser um texto válido.'),
            'fornecedorStatusLic.in' => StringHelper::convertToUtf8('O status do fornecedor deve ser um valor válido (1, 2 ou 3).'),
        ];
    }
    
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => StringHelper::convertToUtf8('Erro de validação dos dados do fornecedor.'),
            'errors' => $validator->errors(),
        ], 422));
    }
}