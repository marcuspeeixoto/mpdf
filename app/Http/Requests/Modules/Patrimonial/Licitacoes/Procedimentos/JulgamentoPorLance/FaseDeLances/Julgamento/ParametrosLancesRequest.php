<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ParametrosLancesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'l13_precoref' => 'required|numeric',
            'l13_difminlance' => 'required|numeric',
            'l13_clapercent' => 'nullable',
            'l13_avisodeacoestabela' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'l13_precoref.required' => StringHelper::convertToUtf8('O preço de referência é obrigatório.'),
            'l13_precoref.numeric' => StringHelper::convertToUtf8('O preço de referência deve ser numérico.'),

            'l13_difminlance.required' => StringHelper::convertToUtf8('O diferença minima de lances é obrigatório.'),
            'l13_difminlance.numeric' => StringHelper::convertToUtf8('O diferença minima deve ser numérico.'),

            'l13_avisodeacoestabela.required' => StringHelper::convertToUtf8('O aviso de ações é obrigatório.'),
            'l13_avisodeacoestabela.numeric' => StringHelper::convertToUtf8('O aviso de ações deve ser numérico.'),
        ];
    }
    
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => StringHelper::convertToUtf8('Erro de validação ao registrar parâmetros registro de preço.'),
            'errors' => $validator->errors(),
        ], 422));
    }
}
