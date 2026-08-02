<?php

namespace Core\Email\Repositories;

use Core\Email\Models\LogEmail;
use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\RepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\ResourceManagerRepositoryTrait;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\UserAgent;

class LogEmailRepository extends ResourceManagerRepository implements RepositoryInterface, ResourceManagerRepositoryInterface, DataProviderRepositoryInterface
{   
    use ResourceManagerRepositoryTrait, DataProviderRepositoryTrait;

    public $filterStatus;

    public function model()
    {
        return new LogEmail();
    }

    public function querySet()
    {
        $filter = $this->filterStatus;
        return LogEmail::query()->when($this->filterStatus, function ($query) use ($filter) {
            if ($filter == 'failed') {
                $query->where('status_kirim', '!=', 'success');
            } else {
                $query->where('status_kirim', 'success');
            }
        });
    }

    public function setStoreData(array $data)
    {
        if($data['type'] == 'command'){
            $data['created_by'] = 'command';
        }

        $data = parent::setStoreData($data);

        if (empty($data['status_kirim'])) {
            $data['status_kirim'] = LogEmail::STATUS_NOT_SEND;
        }

        if (empty($data['ip_address'])) {
            $data['ip_address'] = UserAgent::ipAddress();
        }
        
        if (empty($data['browser'])) {
            $data['browser'] = UserAgent::browser();
        }

        if (empty($data['platform'])) {
            $data['platform'] = UserAgent::platform();
        }
        
        return $data;
    }

    protected function select()
    {
        return [
            'id',
            'to',
            'title',
            'message',
            'status_kirim',
            'time_send',
            'no_send',
            'ip_address',
            'browser',
            'platform',
            'uuid',
            'created_at',
            'created_by',
            'attachment'
        ];
    }
    protected function columns() {
        $columns = $this->select();
        $columns[] = 'tujuan';
        return $columns;
    }

    protected function columnTujuan($key, $row, $data) {
        return $row['to'];
    }
    protected function searchByTujuan($builder, $params)
    {
        return $builder->orWhere('to', $params);
    }

    public function batchNumber()
    {
        $lastBatchNumber = LogEmail::max('batch_number');
        return $lastBatchNumber + 1;
    }
}