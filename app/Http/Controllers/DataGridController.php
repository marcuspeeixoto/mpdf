<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

abstract class DataGridController extends Controller
{
    // Retorna uma nova coleção de recursos
   protected function newCollection($resources, $columns): JsonResource
    {
        // Se for uma coleção de stdClass, converte para array antes
        if ($resources instanceof \Illuminate\Contracts\Pagination\Paginator ||
            $resources instanceof \Illuminate\Pagination\AbstractPaginator) {

            // Paginação: converte cada item manualmente se for stdClass
            $resources->getCollection()->transform(function ($item) {
                return $item instanceof \Illuminate\Database\Eloquent\Model
                    ? $item
                    : (array) $item;
            });
        } elseif (is_iterable($resources)) {
            // Coleção simples (sem paginação)
            $resources = collect($resources)->map(function ($item) {
                return $item instanceof \Illuminate\Database\Eloquent\Model
                    ? $item
                    : (array) $item;
            });
        }

        return JsonResource::collection($resources)->additional([
            'columns' => $columns,
        ]);
    }

    // Retorna um novo recurso individual
    protected function newResource($resource): JsonResource
    {
        return JsonResource::make($resource);
    }

    // Define as colunas que devem ser incluídas na consulta
    protected function columns(Request $request, Builder $query, array $baseColumns): array
    {
        $columns = $request->query('only');

        if (empty($columns)) {
            $columns = array_column(array_filter($baseColumns, function($column) {
                return empty($column['ignore']);
            }), 'name');
        } else {
            // Extrai as colunas da query string e adiciona a chave primária
            $columns = explode(',', $request->query('only'));
            $columns[] = $query->getModel()->getKeyName();
        }

        return $columns;
    }

    // Define as relações que devem ser incluídas na consulta
    protected function include(Request $request, Builder $query): void
    {
        $include = $request->query('include');
        $include = explode('|', $include);
        $include = array_filter($include);
        $include = array_unique($include);

        // Itera sobre as relações a serem incluídas e define as colunas delas
        foreach ($include as $string) {
            [$relation, $columns] = explode(':', $string . ':');

            $query->with([
                $relation => function ($query) use ($columns) {
                    if ($columns) {
                        $columns = explode(',', $columns);
                        $columns[] = $query instanceof BelongsTo ? $query->getOwnerKeyName() : $query->getForeignKeyName();

                        $this->includeColumns($columns, $query);
                    }
                },
            ]);
        }
    }

    // Define a ordem de ordenação dos resultados na consulta
    protected function order(Request $request, Builder $query): void
    {
        $order = $request->query('order');
        if (empty($order)) {
            return;
        }

        $dir = ($request->query('dir'))?$request->query('dir'):'asc';

        // Separa as colunas e define a ordenação
        $columns = array_filter(explode('|', $order));

        $columns = array_map(static function ($columns) {
            return array_filter(explode(',', $columns));
        }, $columns);

        foreach ($columns as $column) {
            $query->orderBy($column[0], $column[1] ?? $dir);
        }
    }

    // Inclui as colunas na consulta
    protected function includeColumns(array $columns, $query): void
    {
        $columns = array_unique($columns);
        $columns = array_map('trim', $columns);
        $columns = implode(',', $columns);
        $query->selectRaw($columns);
    }

    protected function filter(Builder &$builder, Request $request, array $baseColumns): void
    {
        $hasComputed = false;
        foreach ($baseColumns as $col) {
            $colName = is_array($col) ? ($col['name'] ?? '') : $col;
            if (
                stripos(strtolower($colName), 'case when') !== false ||
                stripos(strtolower($colName), 'row_number') !== false ||
                preg_match('/\bover\s*\(/i', $colName)
            ) {
                $hasComputed = true;
                break;
            }
        }
        if ($request->has('filter') && !empty($request->query('filter'))) {
            $filters = explode(',', $request->query('filter'));

            foreach ($filters as $filter) {
                [$column, $value] = array_pad(explode(':', $filter, 2), 2, null);

                if (empty($column) || empty($value)) {
                    continue;
                }

                if (strpos($column, '.') !== false) {
                    [$relation, $relationColumn] = explode('.', $column);
                    $builder->whereHas($relation, function ($query) use ($relationColumn, $value) {
                        $query->where($relationColumn, '=', $value);
                    });
                } else {
                    $builder->where($column, '=', $value);
                }
            }
        }
               
        if ($hasComputed) {
            $builder = \DB::query()->fromSub($builder, 'base');
        }

        if ($hasComputed) {
            $builder = \DB::query()->fromSub($builder, 'base');
        }

        if ($request->has('search') && !empty($request->query('search'))) {
            $search = $request->query('search');

            if (strpos($search, ':') !== false) {
                [$column, $searchValue] = array_pad(explode(':', $search, 2), 2, null);
                if ($column && $searchValue) {
                    $builder->whereRaw("$column::text ILIKE ?", ['%' . $searchValue . '%']);
                }
            } else {
                foreach ($baseColumns as &$column) {
                    if (!empty($column['name']) && strpos($column['name'], ' as ') !== false) {
                        $parts = explode(' as ', $column['name']);
                        if (!empty($parts[1])) {
                            $column['name'] = trim($parts[1]);
                        }
                    }
                }

                $columns = array_column($baseColumns, 'name');
                $builder->where(function ($query) use ($columns, $search) {
                    foreach ($columns as $column) {
                        if (!empty($column)) {
                            $query->orWhereRaw("$column::text ILIKE ?", ['%' . $search . '%']);
                        }
                    }
                });
            }
        }

        if (method_exists($builder, 'filter')) {
            $builder->filter($request->except('only', 'include', 'order', 'page', 'search', 'column'));
        }
    }
    
    public function gridData(Model $model, Request $request, array $columns): JsonResource
    {
        $query = $model->newQuery();

        $columns = $this->columns($request, $query, $columns);
        $this->includeColumns($columns, $query);
        $this->include($request, $query);
        $this->order($request, $query);

        $page = $request->query('page', 1);
        $show = $request->query('show', $query->getModel()->getPerPage());

        if ($this->hasComputedColumns($columns)) {
            $query = \DB::query()->fromSub($query, 'base');
        }

        $this->filter($query, $request, $columns);

        return $this->newCollection(
            $query->paginate($show, ['*'], 'page', $page),
            $columns
        );
    }

    private function hasComputedColumns(array $columns): bool
    {
        foreach ($columns as $column) {
            $name = is_array($column) ? ($column['name'] ?? '') : $column;

            if (
                stripos($name, 'case when') !== false ||
                stripos($name, 'row_number') !== false ||
                preg_match('/\bover\s*\(/i', $name)
            ) {
                return true;
            }
        }

        return false;
    }

    protected function validation(Model $model, array $rules)
    {
        $validator = Validator::make(
            Arr::wrap($model),
            [$rules]
        );

        $validator->validate();
    }

    protected function rules(Model $model, Request $request): array
    {
        return [];
    }
}
