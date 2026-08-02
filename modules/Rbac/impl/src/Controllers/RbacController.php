<?php

namespace Modules\Rbac\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Illuminate\Http\Request;
use Modules\Employee\Client\EmployeeClientInterface;
use Modules\Rbac\Client\RbacClientInterface;

class RbacController extends ApiController
{
    protected EmployeeClientInterface $employeeClient;
    protected RbacClientInterface $rbacClient;

    public function __construct(EmployeeClientInterface $employeeClient, RbacClientInterface $rbacClient)
    {
        $this->employeeClient = $employeeClient;
        $this->rbacClient = $rbacClient;
    }

    /**
     * Get logged-in user permissions list.
     */
    public function myPermissions(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return $this->response('Unauthenticated', 401);
        }

        $roleIds = $this->employeeClient->getRoleIdsByEmployeeUuid($user->uuid);
        $permissions = $this->rbacClient->getUserPermissions($roleIds);

        return $this->response([
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
            'roles' => $roleIds,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Get logged-in user allowed menus list.
     */
    public function myMenus(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return $this->responseError('Unauthenticated', 401);
        }

        $roleIds = $this->employeeClient->getRoleIdsByEmployeeUuid($user->uuid);
        $menus = $this->rbacClient->getAllowedMenus($roleIds);

        return $this->response($menus);
    }
}

?>
