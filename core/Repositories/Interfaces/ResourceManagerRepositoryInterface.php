<?php

namespace Core\Repositories\Interfaces;

interface ResourceManagerRepositoryInterface {
    
    public function get(int $limit);
    public function find($id);
    public function findOrFail($id);    
    public function store(array $params);
    public function update($id, array $params);
    public function destroy($id);
    public function findById($id);
}