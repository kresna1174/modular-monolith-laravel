<?php

namespace Core\QueryLog\Repositories;

use Core\QueryLog\Models\QueryLog;
use Core\Repositories\Interfaces\RepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QueryLogRepositories extends ResourceManagerRepository implements RepositoryInterface, ResourceManagerRepositoryInterface
{
    public function model() {
        return new QueryLog();
    }    

    public function log($module, $controller, $method, $queries)
    {
        $this->model()->where('module', $module)
            ->where('controller', $controller)
            ->where('method', $method)
            ->delete();

        $logs = [];
        foreach ($queries as $query) {        
            $result = DB::connection($query['connection'])->select('explain '.$query['query'], $query['bindings']);   
            $explain = [];
            foreach ($result as $row) {
                $explain[] = $row->{'QUERY PLAN'};
            }
            $logs[] = $this->setStoreData([
                'module' => $query['module'],
                'controller' => $query['controller'],
                'method' => $query['method'],
                'description' => $query['description'],
                'query' => $query['query'],
                'params' => json_encode($query['bindings']),
                'time' => $query['time'],
                'explain' => !empty($explain) ? implode("\n",$explain) : '',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        if ($logs) {
            $this->model()->insert($logs);
        }
    }

    protected function setStoreData(array $data) {
        if (empty($data[$this->uuid])) {
            $data[$this->uuid] = Str::uuid();
        }

        return $data;
    }

    protected function setUpdateData(array $data) {
        return $data;
    }

}