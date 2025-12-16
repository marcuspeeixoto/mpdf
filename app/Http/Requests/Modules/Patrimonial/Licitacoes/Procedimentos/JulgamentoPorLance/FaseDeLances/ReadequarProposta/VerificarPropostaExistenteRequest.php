<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\ReadequarProposta;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class VerificarPropostaExistenteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'itens' => 'required|array',
            'itens.*.orcamitem' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'itens.required' => StringHelper::convertToUtf8('O campo itens é obrigatório.'),
            'itens.array' => StringHelper::convertToUtf8('O campo itens deve ser um array.'),

            'itens.*.orcamitem.required' => StringHelper::convertToUtf8('O campo "orcamitem" é obrigatório e não foi enviado na operação de salvar a proposta.'),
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