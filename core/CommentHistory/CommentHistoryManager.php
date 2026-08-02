<?php

namespace Core\CommentHistory;

use Illuminate\Database\Eloquent\Model;

class CommentHistoryManager
{
    protected $config;    

    public function __construct(array $config = [])
    {
        $this->config = $config;                
    }

    public function init(string $code, Model $transaction = null)
    {        
        $commentHistoryRepository = app()->make($this->config['repository']);
        $commentHistoryTransaction = new $this->config['transaction']($code, $commentHistoryRepository, $transaction); 
        return $commentHistoryTransaction;
    }
}