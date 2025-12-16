<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances\Julgamento;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegistrarLanceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tipoJulg' => 'required|numeric',
            'fornecedorCodigo' => 'required|numeric',
            'valorLance' => 'required|numeric|gt:0',
            'licitacaoCodigo' => 'required|numeric|min:1',
            'numeroLoteCodigo' => 'required_if:tipoJulg,3|numeric',
            'orcamentoItemCodigo' => 'required_if:tipoJulg,1|numeric',
            'licitacaoItemCodigo' => 'required_if:tipoJulg,1|numeric|gt:0'
        ];
    }

    public function messages()
    {
        return [
            'tipoJulg.required' => StringHelper::convertToUtf8('O número do lote é obrigatório.'),
            'tipoJulg.numeric' => StringHelper::convertToUtf8('O número do lote deve ser numérico.'),
            
            'fornecedorCodigo.required' => StringHelper::convertToUtf8('O código do fornecedor é obrigatório.'),
            'fornecedorCodigo.numeric' => StringHelper::convertToUtf8('O código da licitacao do fornecedor deve ser numérico.'),

            'valorLance.required' => StringHelper::convertToUtf8('O valor do lance é obrigatório.'),
            'valorLance.numeric' => StringHelper::convertToUtf8('O valor do lance deve ser numérico.'),
            'valorLance.gt' => StringHelper::convertToUtf8('O valor do lance deve ser maior que zero.'),

            'licitacaoCodigo.required' => StringHelper::convertToUtf8('O código da licitação é obrigatório.'),
            'licitacaoCodigo.numeric' => StringHelper::convertToUtf8('O código da licitação deve ser numérico.'),
            'licitacaoCodigo.min' => StringHelper::convertToUtf8('O código da licitação deve ser maior ou igual a um.'),

            'numeroLoteCodigo.required_if' => StringHelper::convertToUtf8('O número do lote é obrigatório.'),
            'numeroLoteCodigo.numeric' => StringHelper::convertToUtf8('O número do lote deve ser numérico.'),

            'orcamentoItemCodigo.required_if' => StringHelper::convertToUtf8('O código do item de orçamento é obrigatório.'),
            'orcamentoItemCodigo.numeric' => StringHelper::convertToUtf8('O código do item de orçamento deve ser numérico.'),

            'licitacaoItemCodigo.required_if' => StringHelper::convertToUtf8('O código do item da licitação é obrigatório.'),
            'licitacaoItemCodigo.numeric' => StringHelper::convertToUtf8('O código do item da licitação deve ser numérico.'),
            'licitacaoItemCodigo.min' => StringHelper::convertToUtf8('O código do item da licitação deve ser maior ou igual a um.'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => StringHelper::convertToUtf8('Erro de validação para registrar lance.'),
            'errors' => $validator->errors(),
        ], 422));
    }
}
