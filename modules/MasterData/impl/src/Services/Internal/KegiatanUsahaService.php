<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\KegiatanUsahaRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\KegiatanUsahaRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\KegiatanUsahaServiceInterface;
use Modules\MasterData\Impl\Validations\KegiatanUsahaValidation;

class KegiatanUsahaService extends ResourceManagerService implements ResourceManagerServiceInterface, KegiatanUsahaServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(KegiatanUsahaRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new KegiatanUsahaValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => KegiatanUsahaRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
