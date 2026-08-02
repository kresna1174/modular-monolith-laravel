<?php

namespace Modules\MasterData\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\MasterData\Impl\Repositories\BadanUsahaRepository;
use Modules\MasterData\Impl\Repositories\Interfaces\BadanUsahaRepositoryInterface;
use Modules\MasterData\Impl\Services\Interfaces\BadanUsahaServiceInterface;
use Modules\MasterData\Impl\Validations\BadanUsahaValidation;

class BadanUsahaService extends ResourceManagerService implements ResourceManagerServiceInterface, BadanUsahaServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function __construct(BadanUsahaRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function validator($params = [])
    {
        return new BadanUsahaValidation($params);
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => BadanUsahaRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
