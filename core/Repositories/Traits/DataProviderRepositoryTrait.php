<?php

namespace Core\Repositories\Traits;

use Core\QueryHelper;
use Core\Repositories\DataProvider;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait DataProviderRepositoryTrait {

    const SORT_ASC = 'ASC';
    const SORT_DESC = 'DESC';

    protected $useSort = true;
    protected $useSearch = true;
    protected $useFilter = true;
    protected $useAuthor = false;
    protected $defaultPageSize = 10;
    protected $columnDefinition;

    protected function select() {
        return null;
    }

    protected function columns() {
        return [];
    }

    protected function defineColumns(array $columns = null) {
        $columns ??= $this->columns();
        if ($this->useAuthor) {
            $columns = array_merge($columns, $this->authorColumn());
        }
        $definedColumn = [];
        foreach ($columns as $column) {
            if (is_array($column)) {
                foreach($column[1] as $attr) {
                    $definedColumn[$column[0].'_'.$attr] = [$column[0], $attr];
                }
            } else {
                $definedColumn[$column] = $column;
            }
        }

        $this->columnDefinition = $definedColumn;

        return $this->columnDefinition;
    }

    protected function querySet() {
        return null;
    }

    protected function sortable() {
        return;
    }

    protected function filterable() {
        return;
    }

    protected function filterRule() {
        return;
    }

    protected function searchable() {
        return;
    }

    protected function searchRule() {
        return [
            'except' => ['*uuid', '*id', 'created_at', 'updated_at']
        ];
    }

    public function querySetWithAuthor($querySet) {
        $this->useAuthor = true;
        return $querySet
            ->leftJoin(DB::raw('adm_user creator'), 'creator.id', '=', $this->model()->getTable().'.created_by')
            ->leftJoin(DB::raw('adm_user updater'), 'updater.id', '=', $this->model()->getTable().'.updated_by');
    }

    protected function authorColumn() {
        return [
            ['creator', ['complete_name']],
            ['updater', ['complete_name']]
        ];
    }

    protected function setResult($data) {
        $columns= $this->columns();
        if ($columns) {
            $definedColumns = $this->defineColumns($columns);
            $result = [];

            foreach ($data as $key => $row) {
                $row = (array) $row;
                foreach ($definedColumns as $attr => $column) {
                    $columnMethod = 'column'.Str::studly($attr);

                    if (method_exists($this, $columnMethod)) {
                        $result[$key][$attr] = $this->{$columnMethod}($key, $row, $data);
                    } else {
                        $result[$key][$attr] = $row[$attr];
                    }
                }
            }

            return $result;
        }

        return $data;
    }

    protected function sort($querySet, $sort = null) {
        if ($this->useSort || empty($sort)) {
            $params = request()->query();
            $sortable = $this->sortable();
            $sortable ??= $this->columns();
            $sortable = $this->defineColumns($sortable);

            if (!empty($params['sort'])) {
                $sort = $params['sort'];
            }

            if (!is_array($sort) && $sort) {
                $parseSort = explode(',', $sort);
                $sort = [];
                foreach ($parseSort as $columnSort) {
                    $parseColumnSort = explode(':', $columnSort);
                    $orderBy['column'] = $parseColumnSort[0];
                    $orderBy['sort'] = $parseColumnSort[1] ?? self::SORT_ASC;
                    $sort[] = $orderBy;
                }
            }

            if ($sort) {
                foreach ($sort as $orderBy) {
                    $column = $sortable[$orderBy['column']] ?? null;
                    if (!empty($sortable[$orderBy['column']])) {
                        $sortMethod = 'sortBy'.Str::studly($orderBy['column']);
                        if (method_exists($this, $sortMethod)) {
                            $this->{$sortMethod}($querySet, $orderBy['sort'], $orderBy['column'], $column);
                        } else {
                            $column = is_array($column) ? $column[0].'.'.$column[1] : $column;
                            $querySet->orderBy($orderBy['column'], $orderBy['sort']);
                        }
                    }
                }
            }
        }
    }

    protected function buildFilter($builder, $column, $value)
    {
        $rule = $this->filterRule();

        $attr = is_array($column) ? $column[0].'_'.$column[1] : $column;
        $column = is_array($column) ? QueryHelper::decryptedQuerySelect($column[1],$column[0], null, true) : QueryHelper::decryptedQuerySelect($column,$this->model()->getTable(), null, true);

        $type = !empty($rule[$attr]) ? $rule[$attr] : 'contains';
        switch ($type) {
            case 'contains':
                $builder->where(DB::raw('LOWER('.$column.'::text)'), 'ilike', '%'.strtolower($value).'%');
                break;
            case 'startWith':
                $builder->where(DB::raw('LOWER('.$column.'::text)'), 'ilike', strtolower($value).'%');
                break;
            case 'endWith':
                $builder->where(DB::raw('LOWER('.$column.'::text)'), 'ilike', '%'.strtolower($value));
                break;
            case 'in:lower':
                $value = explode(',', $value);
                if ($value) {
                    $builder->whereIn(DB::raw('LOWER('.$column.'::text)'), array_map('strtolower', $value));
                }
                break;
            case 'in':
                $value = explode(',', $value);

                if ($value) {
                    $builder->whereIn(DB::raw($column), $value);
                }

                break;
            case 'between':
                $value = explode(',', $value);
                if (empty($value[1])) {
                    $value[1] = $value[0];
                }

                if (strtolower($value[0]) !== 'null' && strtolower($value[1]) !== 'null') {
                    $builder->whereBetWeen(DB::raw($column), $value);
                } else {
                    if ($value[0] !== 'null') {
                        $builder->where(DB::raw($column), '>=', $value[0]);
                    }

                    if ($value[1] !== 'null') {
                        $builder->where(DB::raw($column), '<=', $value[1]);
                    }
                }

                break;
            default:
                if (is_callable($type)) {
                    $type($builder, $column, $value);
                } else {
                    $builder->where(DB::raw($column), $type, $value);
                }
        }
    }

    protected function filter($querySet) {
        if ($this->useFilter) {
            $params = request()->query();
            $filterable = $this->filterable();
            $filterable ??= $this->columns();
            $filterable = $this->defineColumns($filterable);

            $querySet->where(function(Builder $builder) use ($filterable, $params) {
                foreach ($filterable as $attr => $column) {
                    if (isset($params[$attr])) {
                        $filterMethod = 'filterBy'.Str::studly($attr);
                        if (method_exists($this, $filterMethod)) {
                            $this->{$filterMethod}($builder, $params[$attr], $attr, $column);
                        } else {
                            $this->buildFilter($builder, $column, $params[$attr]);
                        }
                    }
                }
            });
        }
    }

    protected function scope($querySet) {
        $params = request()->query();
        if (!empty($params['scope'])) {
            $scopes = explode(',', $params['scope']);
            $querySet->where(function(Builder $builder) use ($scopes) {
                foreach ($scopes as $scope) {
                    $scopeMethod = 'scope'.Str::studly($scope);
                    if (method_exists($this, $scopeMethod)) {
                        $this->{$scopeMethod}($builder);
                    }
                }
            });
        }
    }

    protected function isMatch($attr, $rules)
    {
        $attr = is_array($attr) ? $attr[0].'_'.$attr[1] : $attr;

        foreach ($rules as $rule) {
            if (fnmatch($rule, $attr)) {
                return true;
            }
        }

        return false;
    }

    protected function search($querySet) {
        if ($this->useSearch) {
            $params = request()->query();
            if (!empty($params['search'])) {
                $searchable = $this->searchable();
                $searchable ??= $this->columns();
                $searchable = $this->defineColumns($searchable);
                $searchRule = $this->searchRule();
                $searchExcept = !empty($searchRule['except']) ? $searchRule['except'] : [];

                $querySet->where(function(Builder $builder) use ($searchable, $params, $searchExcept) {
                    foreach ($searchable as $attr => $column) {
                        $searchMethod = 'searchBy'.Str::studly($attr);
                        if (method_exists($this, $searchMethod)) {
                            $this->{$searchMethod}($builder, $params['search'], $attr, $column);
                        } else {
                            if (!$this->isMatch($column, $searchExcept)) {
                                $column = is_array($column) ? QueryHelper::decryptedQuerySelect($column[1],$column[0], null, true) : QueryHelper::decryptedQuerySelect($column,$this->model()->getTable(), null, true);
                                $builder->orWhere(DB::raw('LOWER('.$column.'::text)'), 'like', '%'.strtolower($params['search']).'%');
                            }
                        }
                    }
                });
            }
        }
    }

    protected function buildSelectedColumn($querySet) {
        $select = $this->select() ?? $this->columns();

        if ($this->useAuthor) {
            $select = array_merge($select, $this->authorColumn());
        }

        if ($select) {
            $selectedColumn = QueryHelper::buildSelect($select, $this->model()->getTable());

            return $querySet->select($selectedColumn);
        }
    }

    public function dataProviderQuerySet(array $config = []) {
        $querySet = $config['querySet'] ?? $this->querySet();

        $this->buildSelectedColumn($querySet);
        $this->filter($querySet);
        $this->scope($querySet);
        $this->search($querySet);

        $sort = null;

        if (!empty($config['sort'])) {
            foreach ($config['sort'] as $column => $order) {
                $sort[] = ['column' => $column, 'sort' => $order];
            }
        }

        $this->sort($querySet, $sort);
        return $querySet;
    }

    public function dataProvider(array $config = []) {
        $params = request()->query();
        $querySet = $this->dataProviderQuerySet($config);
        if (!empty($config['pagination'])) {
            $pageSize = $params['page_size'] ?? null;

            if (!$pageSize) {
                $pageSize = $config['pagination']['pageSize'] ?? $this->defaultPageSize;
            }

            $result = $querySet->paginate($pageSize)->toArray();
            $result['data'] = $this->setResult($result['data']);
        } else {
            $result = $querySet->get()->toArray();
            $result = $this->setResult($result);
        }

        return new DataProvider($result);
    }
}
