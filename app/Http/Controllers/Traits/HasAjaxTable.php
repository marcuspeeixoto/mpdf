<?php


namespace App\Http\Controllers\Traits;

use Illuminate\Http\Request;

trait HasAjaxTable
{
    protected function ajaxTable(Request $request, array $headers, array $filters, array $actions, $dados)
    {
        if ($request->ajax()) {
            return view('components.table-partials.table-body', compact('headers', 'filters', 'actions', 'dados'))->render();
        }

        return null;
    }
}
