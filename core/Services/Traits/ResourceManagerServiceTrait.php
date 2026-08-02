<?php

namespace Core\Services\Traits;

use Core\DataValidation;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

trait ResourceManagerServiceTrait {
    
    protected $repository;

    public function __construct(ResourceManagerRepositoryInterface $repository)
    {        
        $this->repository = $repository;
    }

    public function get(int $limit = null) {
        return $this->repository->get($limit);
    }

    public function show($id, array $params = []) {
        return $this->repository->findOrFail($id);
    }

    public function store(array $params = []) {       
        $this->validator($params)->validate('store');
        $result = $this->repository->store($params);
        
        if (!$result) {
            throw new BadRequestException('Failed to save data.');
        }

        return $result;
    }

    public function update($id, array $params = []) { 
        $params['id'] = $id;
        $this->validator($params)->validate('update');
        $result = $this->repository->update($id, $params);
        
        if (!$result) {
            throw new BadRequestException('Failed to save data.');
        }

        return $result;
    }

    public function destroy($id) {
        $result = $this->repository->destroy($id);
        
        if (!$result) {
            throw new BadRequestException('Failed to delete data.');
        }

        return $result;
    }

    protected function validator(array $params) {
        return new DataValidation($params);
    }

    public function findById($id)
    {
        return $this->repository->findById($id);
    }
}