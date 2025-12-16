<?php

namespace App\Http\Requests\Modules\Patrimonial\Licitacoes\Procedimentos\JulgamentoPorLance\FaseDeLances;

use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AnexarDocumentoLicitacaoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'liclicita' => 'required|numeric|min:1',
            'pdf_file' => 'required|file|mimes:pdf|max:10240'
        ];
    }

    public function messages()
    {
        return [
            'liclicita.required' => StringHelper::convertToUtf8('O código da licitação é obrigatório.'),
            'liclicita.numeric' => StringHelper::convertToUtf8('O código da licitação deve ser numérico.'),
            'liclicita.min' => StringHelper::convertToUtf8('O código da licitação deve ser maior ou igual a um.'),

            'pdf_file.required' => StringHelper::convertToUtf8('O arquivo PDF é obrigatório.'),
            'pdf_file.file' => StringHelper::convertToUtf8('O arquivo enviado deve ser válido.'),
            'pdf_file.mimes' => StringHelper::convertToUtf8('O arquivo deve estar no formato PDF.'),
            'pdf_file.max' => StringHelper::convertToUtf8('O arquivo PDF não pode ultrapassar 10MB.'),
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
