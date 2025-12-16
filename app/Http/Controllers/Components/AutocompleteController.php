<?php
namespace App\Http\Controllers\Components;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Regulacao\AutocompleteService;

class AutocompleteController extends Controller
{
    public function buscar(Request $request, $tabela, $campoId, $campoDescr)
    {
        $dados = AutocompleteService::buscar(
            $tabela,
            $campoId,
            $campoDescr,
            $request->get('query', '')
        );

        return response()->json($dados);
    }
}

