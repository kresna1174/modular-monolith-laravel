<?php

namespace Core\CommentHistory\Controllers\Traits;

use Illuminate\Support\Facades\Route;
use Throwable;

trait CommentHistoryControllerTrait {
    
    protected $service;
    protected $request;    

    public static function commentHistoryRoute(array $options = []) 
    {                
        $only = ['activity', 'response', 'activity-response', 'comment'];
 
        if (isset($options['except'])) {
            $only = array_diff($only, (array) $options['except']);
        }

        if (in_array('comment', $only)) {
            Route::prefix(self::$resourceName)->group(function() {
                Route::get('{id}/comment', [self::class, 'getComment']);
            });
        }  
        
        if (in_array('activity', $only)) {
            Route::prefix(self::$resourceName)->group(function() {            
                Route::get('activity', [self::class, 'getActivity']);                
            });
        }   
        
        if (in_array('response', $only)) {
            Route::prefix(self::$resourceName)->group(function() {                
                Route::get('response', [self::class, 'getResponse']);                
            });
        }  
        
        if (in_array('response', $only)) {
            Route::prefix(self::$resourceName)->group(function() {                
                Route::get('activity-response', [self::class, 'getActivityResponse']);
                Route::get('{id}/activity-response', [self::class, 'getActivityResponse']);
            });
        }  
    }

    public function getComment($id) 
    {
        try {                                    
            $result = $this->service->getComment($id);      
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        } 
    }

    public function getActivity() 
    {
        try {                                    
            $result = $this->service->getActivity();
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }        
    }

    public function getResponse() 
    {
        try {                                    
            $result = $this->service->getResponse();
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }        
    }

    public function getActivityResponse($id = null) 
    {
        try {                                    
            $result = $this->service->getActivityResponse($id);
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }        
    }
}