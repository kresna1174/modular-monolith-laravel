<?php

namespace Core\Approval\Controllers\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Throwable;

trait ApprovalControllerTrait {
    
    protected $service;
    protected $request;    

    public static function approvalRoute(array $options = []) 
    {                
        $only = ['approval', 'approver-type'];

        if (isset($options['except'])) {
            $only = array_diff($only, (array) $options['except']);
        }
        
        if (in_array('approver-type', $only)) {
            Route::prefix(self::$resourceName)->group(function() {                                
                Route::get('approval/approver-type', [self::class, 'getApproverType']);                
            });
        } 

        if (in_array('approval', $only)) {
            Route::prefix(self::$resourceName)->group(function() {                                
                Route::get('{id}/approval', [self::class, 'approval']);
                Route::put('{id}/approval', [self::class, 'approvalAction']);
            });
        } 
    }

    public function getApproverType() 
    {
        try {                                    
            $result = $this->service->getApproverType();
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }        
    }

    public function approval($id)
    {
        try {                                                
            $result = $this->service->approval($id);            
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        } 
    }

    public function approvalAction($id, Request $request) 
    {
        try {                                    
            $params = $request->input();   
            $this->service->approvalAction($id, $params);            
            return $this->response('Success to save data.');
        } catch (Throwable $e) {
            return $this->error($e);
        } 
    }
}