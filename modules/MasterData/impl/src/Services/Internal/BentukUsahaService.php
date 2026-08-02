<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\BentukUsahaRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\BentukUsahaRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\BentukUsahaServiceInterface;
use Modules\MasterData\Impl\Validations\BentukUsahaValidation;

class BentukUsahaService extends ResourceManagerService implements ResourceManagerServiceInterface, BentukUsahaServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(BentukUsahaRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new BentukUsahaValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => BentukUsahaRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
