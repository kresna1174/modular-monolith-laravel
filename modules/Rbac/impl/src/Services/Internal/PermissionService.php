<?php

namespace Modules\Rbac\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Modules\Rbac\Impl\Repositories\Interfaces\PermissionRepositoryInterface;
use Modules\Rbac\Impl\Services\Interfaces\PermissionServiceInterface;
use Modules\Rbac\Impl\Validations\PermissionValidation;

class PermissionService extends ResourceManagerService implements ResourceManagerServiceInterface, PermissionServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    public function validator($params = [])
    {
        return new PermissionValidation($params);
    }
}

?>
