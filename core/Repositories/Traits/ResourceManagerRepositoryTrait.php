<?php

namespace Core\Repositories\Traits;

use Core\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

trait ResourceManagerRepositoryTrait {

    protected $uuid = 'uuid';

    public function baseQuery() {
        return $this->model()->query();
    }

    public function get(int $limit = null) {
        if ($limit) {
            return $this->baseQuery()->paginate($limit);
        }

        return $this->baseQuery()->get();
    }

    public function find($id) {
        if ($this->uuid) {
            if (!$this->isUuid($id)) {
                return null;
            }

            return $this->baseQuery()->where($this->model()->getTable().'.uuid', $id)->first();
        } else {
            return $this->baseQuery()->find($id);
        }
    }

    public function findOrFail($id) {
        if ($this->uuid) {
            if (!$this->isUuid($id)) {
                throw new ModelNotFoundException();
            }
            return $this->baseQuery()->where($this->model()->getTable().'.uuid', $id)->firstOrFail();
        } else {
            return $this->baseQuery()->findOrFail($id);
        }
    }

    public function store(array $params = []) {
        return $this->model()->create($this->setStoreData($params));
    }

    public function update($id, array $params = []) {      
        if ($this->uuid) {
            if (!$this->isUuid($id)) {
                throw new ModelNotFoundException();
            }
            $data = $this->model()->where('uuid', $id)->firstOrFail();
        } else {
            $data = $this->model()->findOrFail($id);
        }

        return $data->update($this->setUpdateData($params));
    }

    public function destroy($id) {
        if ($this->uuid) {
            if (!$this->isUuid($id)) {
                throw new ModelNotFoundException();
            }
            $data = $this->model()->where('uuid', $id)->firstOrFail();
        } else {
            $data = $this->model()->findOrFail($id);
        }
        
        return $data->delete();
    }

    protected function setStoreData(array $data) {
        if (empty($data[$this->uuid])) {
            $data[$this->uuid] = Str::uuid();
        }
        
        if (empty($data['created_by'])) {
            if (app()->runningInConsole() || $this instanceof \Illuminate\Contracts\Queue\ShouldQueue) {
                $data['created_by'] = 0;
            } else {
                $data['created_by'] = Auth::user()->{$this->authId ?? 'id'};
            }
        }
        
        return $data;
    }

    protected function setUpdateData(array $data) {
        if (empty($data['updated_by'])) {
            $data['updated_by'] = Auth::user()->{$this->authId ?? 'id'};
        }
        return $data;
    }

    protected function isUuid($value)
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value);
    }

    public function findById($id) {
        return $this->model()->where($this->model()->getTable().'.id', $id)->first();
    }
}