<?php

namespace Modules\Vendor\Impl\Controllers;

use Core\Auth;
use Core\Controllers\ApiController;
use Core\Controllers\Traits\ApiResourceManagerControllerTrait;
use Illuminate\Http\Request;
use Modules\Vendor\Impl\Services\Interfaces\VendorServiceInterface;
use Throwable;

class VendorController extends ApiController
{
    use ApiResourceManagerControllerTrait;

    public function __construct(VendorServiceInterface $service)
    {
        $this->service = $service;
        $this->service->setUser(Auth::user());
    }

    /**
     * Process approval action (Approve, Reject, Revision) for a vendor activation request.
     */
    public function action($id, Request $request)
    {
        try {
            $request->validate([
                'status' => ['required', 'string', 'in:APPROVED,REJECTED,REVISION'],
                'comment' => ['nullable', 'string'],
            ]);

            $user = Auth::user();
            if (!$user) {
                return $this->responseError('Unauthenticated', 401);
            }

            $status = $request->input('status');
            $comment = $request->input('comment');

            // Delegates to service layer for consistency
            $result = $this->service->processApprovalAction((int) $id, $user->id, $status, $comment);

            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }
}

?>
