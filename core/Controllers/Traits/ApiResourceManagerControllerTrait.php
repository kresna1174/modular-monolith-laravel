<?php

namespace Core\Controllers\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Throwable;

trait ApiResourceManagerControllerTrait {
    
    protected $service;
    protected $request;    

    public static function route(array $options = []) {                
        $only = ['rules', 'index', 'show', 'store', 'update', 'destroy'];

        if (isset($options['except'])) {
            $only = array_diff($only, (array) $options['except']);
        }

        if (in_array('rules', $only)) {
            Route::prefix(self::$resourceName)->group(function() {
                Route::get('rules', [self::class, 'rules']);
            });
        }

        Route::apiResource(self::$resourceName, self::class, array_merge([
            'only' => $only,
        ], $options));              
    }

    public function rules() {
        try {                        
            $rules = $this->request->rules();
            return $this->response($rules);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function index() {
        try {                                    
            $result = $this->service->get();
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function show(string $id) {   
        try {                           
            $result = $this->service->show($id);
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function store(Request $request) {
        try {           
            $params = $request->input();            
            $this->service->store($params);
            return $this->response('Success to save data.');
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function update(string $id, Request $request) {
        try {           
            $params = $request->input();                        
            $this->service->update($id, $params);
            return $this->response('Success to save data.');
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }

    public function destroy(string $id) {
        try {                                            
            $this->service->destroy($id);
            return $this->response('Success to delete data.');
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }
}