<?php

namespace Modules\Rbac\Impl\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Core\Auth;
use Modules\Employee\Client\EmployeeClientInterface;
use Modules\Rbac\Client\RbacClientInterface;

class CheckPermission
{
    protected EmployeeClientInterface $employeeClient;
    protected RbacClientInterface $rbacClient;

    public function __construct(EmployeeClientInterface $employeeClient, RbacClientInterface $rbacClient)
    {
        $this->employeeClient = $employeeClient;
        $this->rbacClient = $rbacClient;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = Auth::user();
        if (!$user || !isset($user->uuid)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access Denied: Unauthenticated.',
                'error_code' => 'UNAUTHENTICATED'
            ], 401);
        }

        // Get Role IDs from Employee module client
        $roleIds = $this->employeeClient->getRoleIdsByEmployeeUuid($user->uuid);

        // Check permission via Rbac module client
        if (!$this->rbacClient->hasPermission($roleIds, $permission)) {
            return response()->json([
                'status' => 'error',
                'message' => "Access Denied: You do not have permission ({$permission}) to perform this action.",
                'error_code' => 'INSUFFICIENT_PERMISSIONS',
                'metadata' => [
                    'required_permission' => $permission
                ]
            ], 403);
        }

        return $next($request);
    }
}

?>
