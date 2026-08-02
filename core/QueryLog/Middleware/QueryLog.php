<?php

namespace Core\QueryLog\Middleware;

use Closure;
use Core\QueryLog\Repositories\QueryLogRepositories;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class QueryLog
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $module = 'iProc'): Response
    {       
        if (config('params.queryLog.enabled')) {
            $GLOBALS['queryLog'] = []; 
            $routeAction = $request->route()->getAction();
            $controller = $routeAction['controller'] ?? 'Unknown';        
            $parse = explode('@', $controller);
            $controller = $parse[0];
            $method = $parse[1] ?? 'Unknown';
            $description = $this->getDescription($controller, $method);

            DB::listen(function(QueryExecuted $query) use ($module, $controller, $method, $description) {
                $GLOBALS['queryLog'][] = [
                    'connection' => $query->connectionName,
                    'module' => $module,
                    'controller' => $controller,
                    'method' => $method,
                    'description' => $description,
                    'query' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $query->time
                ];
            });
        }

        $result = $next($request);

        if (config('params.queryLog.enabled')) {
            if ($result instanceof Response && $result->getStatusCode() < 399) {
                $queryLogRepository = app()->make(QueryLogRepositories::class);
                $queryLogRepository->log($module, $controller, $method, $GLOBALS['queryLog']);
            }
        }

        return $result;
    }

    protected function getDescription($controller, $method) {
        $parse = explode('\\', $controller);
        $name = end($parse);
        $name = str_replace('Controller', '', $name);
        return $name.' '.$method;
    }
}
