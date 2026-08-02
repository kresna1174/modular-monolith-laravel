<?php

namespace Modules\Rbac\Impl\Services\Clients;

use Modules\Rbac\Client\RbacClientInterface;
use Modules\Rbac\Impl\Models\Permission;
use Modules\Rbac\Impl\Models\Menu;

class RbacImplService implements RbacClientInterface
{
    /**
     * Check if user roles have a specific permission.
     */
    public function hasPermission(array $roleIds, string $permissionName): bool
    {
        if (empty($roleIds)) {
            return false;
        }

        return Permission::query()
            ->join('role_permission', 'role_permission.permission_id', '=', 'permissions.id')
            ->whereIn('role_permission.role_id', $roleIds)
            ->where('permissions.name', $permissionName)
            ->exists();
    }

    /**
     * Get list of all permissions associated with the given user roles.
     */
    public function getUserPermissions(array $roleIds): array
    {
        if (empty($roleIds)) {
            return [];
        }

        return Permission::query()
            ->join('role_permission', 'role_permission.permission_id', '=', 'permissions.id')
            ->whereIn('role_permission.role_id', $roleIds)
            ->distinct()
            ->pluck('permissions.name')
            ->toArray();
    }

    /**
     * Get list of allowed menu items for the given user roles.
     */
    public function getAllowedMenus(array $roleIds): array
    {
        $userPermissions = $this->getUserPermissions($roleIds);

        // Fetch top-level menus with children and permissions eager loaded
        $menus = Menu::query()
            ->whereNull('parent_id')
            ->with(['children.permission', 'permission'])
            ->orderBy('order')
            ->get();

        $allowedMenus = [];

        foreach ($menus as $menu) {
            if ($this->isMenuAllowed($menu, $userPermissions)) {
                $menuData = $menu->toArray();
                
                // Filter child submenu items
                $filteredChildren = [];
                foreach ($menu->children as $child) {
                    if ($this->isMenuAllowed($child, $userPermissions)) {
                        $filteredChildren[] = $child->toArray();
                    }
                }
                $menuData['children'] = $filteredChildren;
                $allowedMenus[] = $menuData;
            }
        }

        return $allowedMenus;
    }

    /**
     * Check if a specific menu item is allowed based on user permissions list.
     */
    private function isMenuAllowed($menu, array $userPermissions): bool
    {
        if (!$menu->permission_id || !$menu->permission) {
            return true; // No permission restrictions
        }

        return in_array($menu->permission->name, $userPermissions);
    }
}

?>
