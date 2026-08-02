<?php

namespace Modules\Vendor\Impl\Repositories;

use Core\Repositories\Interfaces\DataProviderRepositoryInterface;
use Core\Repositories\Interfaces\ResourceManagerRepositoryInterface;
use Core\Repositories\Interfaces\WithUserObjectRepositoryInterface;
use Core\Repositories\ResourceManagerRepository;
use Core\Repositories\Traits\DataProviderRepositoryTrait;
use Core\Repositories\Traits\UserObjectRepositoryTrait;
use Illuminate\Support\Str;
use Modules\Vendor\Impl\Models\Vendor;
use Modules\Vendor\Impl\Repositories\Interfaces\VendorRepositoryInterface;

class VendorRepository extends ResourceManagerRepository implements ResourceManagerRepositoryInterface, DataProviderRepositoryInterface, VendorRepositoryInterface, WithUserObjectRepositoryInterface
{
    use DataProviderRepositoryTrait;
    use UserObjectRepositoryTrait;

    protected $uuid = null; // Do not use UUID-based search in find/findOrFail

    public function model()
    {
        return new Vendor();
    }

    protected function querySet()
    {
        return $this->model()->query();
    }

    protected function columns()
    {
        return [
            'id', 'uuid', 'name', 'code', 'email', 'pic', 'npwp', 'bentuk_usaha_id', 'badan_usaha_id',
            'kegiatan_usaha_id', 'jenis_kegiatan_usaha_id', 'country_id', 'province_id', 'city_id', 'pos_code', 'address',
            'latitude', 'longitude', 'telp', 'website', 'currency', 'director_name', 'telp_pic', 'vendor_group',
            'status_rekanan', 'status_skt', 'tahap', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at',
        ];
    }

    protected function setStoreData(array $data)
    {
        if (empty($data['uuid'])) {
            $data['uuid'] = (string) Str::uuid();
        }
        return parent::setStoreData($data);
    }

    public function userQuerySet($builder, $user)
    {

    }
}

?>
