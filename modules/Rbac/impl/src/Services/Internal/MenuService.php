<?php

namespace Modules\Rbac\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\Rbac\Impl\Repositories\Interfaces\MenuRepositoryInterface;
use Modules\Rbac\Impl\Services\Interfaces\MenuServiceInterface;
use Modules\Rbac\Impl\Validations\MenuValidation;

class MenuService extends ResourceManagerService implements ResourceManagerServiceInterface, MenuServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function validator($params = [])
    {
        return new MenuValidation($params);
    }
}

?>
