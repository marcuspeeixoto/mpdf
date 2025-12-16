<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\ReadequarProposta;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SalvarPropostaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'licitacao' => 'required',
            'lote' => 'required',
            'orcamforne' => 'required',
            'itens' => 'required|array',
            'itens.*.ordem' => 'required',
            'itens.*.vlrUnitario' => 'required|numeric',
            'itens.*.vlrTotal' => 'required|numeric',
            'itens.*.orcamitem' => 'required',
            'itens.*.marca' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'licitacao.required' => StringHelper::convertToUtf8('O campo licitação é obrigatório.'),

            'lote.required' => StringHelper::convertToUtf8('O campo lote é obrigatório.'),

            'orcamforne.required' => StringHelper::convertToUtf8('O campo orcamforne é obrigatório.'),

            'itens.required' => StringHelper::convertToUtf8('O campo itens é obrigatório.'),
            'itens.array' => StringHelper::convertToUtf8('O campo itens deve ser um array.'),

            'itens.*.ordem.required' => StringHelper::convertToUtf8('O campo "ordem" é obrigatório e não foi enviado na operação de salvar a proposta.'),

            'itens.*.vlrUnitario.required' => StringHelper::convertToUtf8('O valor unitário do item é obrigatório e não foi informado.'),
            'itens.*.vlrUnitario.numeric' => StringHelper::convertToUtf8('O valor unitário do item deve ser um número válido.'),

            'itens.*.vlrTotal.required' => StringHelper::convertToUtf8('O valor total do item é obrigatório e não foi informado.'),
            'itens.*.vlrTotal.numeric' => StringHelper::convertToUtf8('O valor total do item deve ser um número válido.'),

            'itens.*.orcamitem.required' => StringHelper::convertToUtf8('O campo "orcamitem" é obrigatório e não foi enviado na operação de salvar a proposta.'),

            'itens*.marca' => StringHelper::convertToUtf8('O campo marca deve ser um texto.'),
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