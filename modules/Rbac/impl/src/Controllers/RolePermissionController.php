<?php

namespace Modules\Rbac\Impl\Controllers;

use Core\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Rbac\Impl\Models\RolePermission;
use Modules\Rbac\Impl\Models\Permission;

class RolePermissionController extends ApiController
{
    /**
     * Get permission mapping for a specific role.
     */
    public function show($roleId)
    {
        $rolePermissions = RolePermission::where('role_id', $roleId)
            ->with(['permission'])
            ->get();

        return $this->response($rolePermissions);
    }

    /**
     * Sync permissions assigned to a role.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'role_id' => ['required', 'integer'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $roleId = $request->input('role_id');
        $permissionIds = $request->input('permissions', []);

        DB::transaction(function () use ($roleId, $permissionIds) {
            // Delete existing mappings
            RolePermission::where('role_id', $roleId)->delete();

            // Insert new mappings
            foreach ($permissionIds as $permId) {
                RolePermission::create([
                    'role_id' => $roleId,
                    'permission_id' => $permId,
                ]);
            }
        });

        return $this->response('Permissions synced successfully.');
    }
}

?>
