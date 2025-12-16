<?php
namespace App\Http\Requests\Modules\Regulacao;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreVeiculoDestinoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tf18_i_destino'      => 'required|integer',
            'cgs_id'              => 'required|integer',
            'tf18_d_datasaida'    => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'tf18_i_destino.required'   => 'O campo DESTINO é obrigatório.',
            'cgs_id.required'           => 'O campo PACIENTE é obrigatório.',
            'tf18_d_datasaida.required' => 'Informe a data da viagem.',
        ];
    }


}
