<?php

namespace Core\Repositories\Interfaces;

interface DataProviderRepositoryInterface {
    
    public function dataProviderQuerySet();
    public function dataProvider(array $config);
}