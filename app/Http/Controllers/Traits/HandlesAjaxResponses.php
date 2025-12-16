<?php


namespace App\Http\Controllers\Traits;

use Illuminate\Http\Request;

trait HandlesAjaxResponses
{
    /**
     * Retorna resposta AJAX padronizada
     *
     * - GET ? retorna HTML parcial
     * - POST/PUT/PATCH/DELETE ? retorna JSON
     */
    protected function ajaxResponse(Request $request, string $view, array $data = [], $successMessage = null)
    {
        // Se for GET AJAX ? retorna HTML parcial
        if ($request->ajax() && $request->isMethod('get')) {
            return view($view, $data)->render();
        }

        // Se for AJAX e não for GET ? retorna JSON
        if ($request->ajax()) {
            if ($successMessage) {
                return response()->json(['success' => $successMessage]);
            }
            return response()->json($data);
        }

        // Senão ? retorna a view normal
        return view($view, $data);
    }

    /**
     * Retorna erro padronizado em JSON se for AJAX
     */
    protected function ajaxError(Request $request, string $message = 'Erro ao processar requisição.', int $code = 500)
    {
        if ($request->ajax()) {
            return response()->json(['error' => $message], $code);
        }

        return redirect()->back()->with('error', $message);
    }
}
