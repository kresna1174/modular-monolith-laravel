<?php

namespace Core\Services\Interfaces;

interface ResourceManagerServiceInterface {

    public function get(int $limit);
    public function show($id);
    public function store(array $params);
    public function update($id, array $params);
    public function destroy($id);
    public function findById($id);
}