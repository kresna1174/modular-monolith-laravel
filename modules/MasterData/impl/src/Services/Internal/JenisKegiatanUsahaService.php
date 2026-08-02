<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\JenisKegiatanUsahaRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\JenisKegiatanUsahaRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\JenisKegiatanUsahaServiceInterface;
use Modules\MasterData\Impl\Validations\JenisKegiatanUsahaValidation;

class JenisKegiatanUsahaService extends ResourceManagerService implements ResourceManagerServiceInterface, JenisKegiatanUsahaServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(JenisKegiatanUsahaRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new JenisKegiatanUsahaValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => JenisKegiatanUsahaRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
