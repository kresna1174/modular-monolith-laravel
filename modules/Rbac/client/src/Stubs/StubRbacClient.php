<?php

namespace Modules\Rbac\Client\Stubs;

use Modules\Rbac\Client\RbacClientInterface;

class StubRbacClient implements RbacClientInterface
{
    public function hasPermission(array $roleIds, string $permissionName): bool
    {
        return true;
    }

    public function getAllowedMenus(array $roleIds): array
    {
        return [];
    }

    public function getUserPermissions(array $roleIds): array
    {
        return [];
    }
}

?>
