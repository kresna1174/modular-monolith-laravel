<?php

namespace Modules\Rbac\Client;

interface RbacClientInterface
{
    /**
     * Check if user roles have a specific permission.
     *
     * @param array $roleIds
     * @param string $permissionName
     * @return bool
     */
    public function hasPermission(array $roleIds, string $permissionName): bool;

    /**
     * Get list of allowed menu items for the given user roles.
     *
     * @param array $roleIds
     * @return array
     */
    public function getAllowedMenus(array $roleIds): array;

    /**
     * Get list of all permissions associated with the given user roles.
     *
     * @param array $roleIds
     * @return array
     */
    public function getUserPermissions(array $roleIds): array;
}

?>
