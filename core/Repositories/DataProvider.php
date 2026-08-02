<?php

namespace Core\Repositories;

class DataProvider 
{
    protected $dataSet;

    public function __construct($dataSet)
    {
        $this->dataSet = $dataSet;
    }

    public function get() {
        return $this->dataSet;
    }

    public function getData() {
        return $this->dataSet['data'];
    }
}