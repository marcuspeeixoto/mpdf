<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LiberarMicroEmpresasRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tipoJulg' => 'required|numeric',
            'codigoLicitacao' => 'required|numeric',
            'codigoLicitacaoItem' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'tipoJulg.required' => StringHelper::convertToUtf8('O código do tipo de julgamento é obrigatório.'),
            'tipoJulg.numeric' => StringHelper::convertToUtf8('O código do tipo de julgamento é valor numérico.'),
            'codigoLicitacao.required' => StringHelper::convertToUtf8('O código da licitação é obrigatório.'),
            'codigoLicitacao.numeric' => StringHelper::convertToUtf8('O código da licitação deve ser um valor numérico.'),
            'codigoLicitacaoItem.required' => StringHelper::convertToUtf8('O código da licitação item é obrigatório.'),
            'codigoLicitacaoItem.numeric' => StringHelper::convertToUtf8('O código da licitação item deve ser um valor numérico.'),
        ];
    }
    
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => StringHelper::convertToUtf8('Erro de validação do status do fornecedor.'),
            'errors' => $validator->errors(),
        ], 422));
    }
}