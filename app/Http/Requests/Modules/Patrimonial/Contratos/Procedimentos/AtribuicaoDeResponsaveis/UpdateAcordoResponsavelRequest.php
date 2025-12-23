<?php

namespace App\Http\Requests\Modules\Patrimonial\Contratos\Procedimentos\AtribuicaoDeResponsaveis;

use App\Models\AcordoResponsavel;
use App\Support\String\StringHelper;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAcordoResponsavelRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $response = response()->json([
            'message' => StringHelper::convertToUtf8('Erro de validação.'),
            'errors'  => $validator->errors()
        ], 422);

        throw new \Illuminate\Validation\ValidationException($validator, $response);
    }

    public function rules()
    {
        return [
            'ar101_acordo' => 'required|integer',
            'ar101_responsavel' => 'required|integer',
            'ar101_tipo' => 'required|integer',
            'ar101_datainicial' => 'required|date',
            'ar101_datafinal' => 'required|date|after_or_equal:ar101_datainicial',
            'z01_numcgm' => 'required|integer',
            'z01_email' => 'required|email',
        ];
    }

    public function messages()
    {
        return [
            'ar101_acordo.required' => StringHelper::convertToUtf8('O acordo é obrigatório.'),
            'ar101_responsavel.required' => StringHelper::convertToUtf8('O responsável é obrigatório.'),
            'ar101_tipo.required' => StringHelper::convertToUtf8('O tipo do responsável deve ser informado.'),
            'ar101_datainicial.required' => StringHelper::convertToUtf8('A data inicial é obrigatória.'),
            'ar101_datafinal.required' => StringHelper::convertToUtf8('A data final é obrigatória.'),
            'ar101_datafinal.after_or_equal' => StringHelper::convertToUtf8('A data final não pode ser menor que a inicial.'),
            'z01_numcgm.required' => StringHelper::convertToUtf8('O número do CGM deve ser informado.'),
            'z01_email.required' => StringHelper::convertToUtf8('O e-mail é obrigatório.'),
            'z01_email.email' => StringHelper::convertToUtf8('Informe um e-mail válido.'),
        ];
    }

    public function withValidator($validator)
    {
        $id = $this->route('codigoResponsavel');

        $validator->after(function ($validator) use ($id) {
            $existeConflito = AcordoResponsavel::where('ar101_acordo', $this->ar101_acordo) 
                ->where('ar101_responsavel', $this->z01_numcgm)
                ->where('ar101_tipo', $this->ar101_tipo)
                ->where('ar101_codigo', '!=', $id)
                ->where(function ($q) {
                    $q->whereRaw(
                        'ar101_datainicial <= CAST(? AS DATE)',
                        [$this->ar101_datafinal]
                    )
                    ->whereRaw(
                        'ar101_datafinal >= CAST(? AS DATE)',
                        [$this->ar101_datainicial]
                    );
                })
                ->exists();

            if ($existeConflito) {
                $validator->errors()->add(
                    'ar101_datainicial', 
                    StringHelper::convertToUtf8(
                        'Já existe um responsável deste tipo dentro do período informado.'
                    )
                );
            }
        });
    }
}

