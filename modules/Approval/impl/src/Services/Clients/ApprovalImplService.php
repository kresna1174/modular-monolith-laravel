<?php

namespace Modules\Approval\Impl\Services\Clients;

use Illuminate\Support\Facades\DB;
use Modules\Approval\Client\ApprovalClientInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestHistoryRepositoryInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestRepositoryInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestUserRepositoryInterface;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRuleRepositoryInterface;
use Modules\Employee\Client\EmployeeClientInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ApprovalImplService implements ApprovalClientInterface
{
    protected EmployeeClientInterface $employeeClient;
    protected ApprovalRuleRepositoryInterface $ruleRepository;
    protected ApprovalRequestRepositoryInterface $requestRepository;
    protected ApprovalRequestUserRepositoryInterface $requestUserRepository;
    protected ApprovalRequestHistoryRepositoryInterface $historyRepository;

    public function __construct(
        EmployeeClientInterface $employeeClient,
        ApprovalRuleRepositoryInterface $ruleRepository,
        ApprovalRequestRepositoryInterface $requestRepository,
        ApprovalRequestUserRepositoryInterface $requestUserRepository,
        ApprovalRequestHistoryRepositoryInterface $historyRepository
    ) {
        $this->employeeClient = $employeeClient;
        $this->ruleRepository = $ruleRepository;
        $this->requestRepository = $requestRepository;
        $this->requestUserRepository = $requestUserRepository;
        $this->historyRepository = $historyRepository;
    }

    /**
     * Initiate a new approval request for a document.
     */
    public function initiate(string $sourceType, int $sourceId, array $dynamicApprovers = []): array
    {
        return DB::transaction(function () use ($sourceType, $sourceId, $dynamicApprovers) {
            // Cancel any existing pending/revision request for this source to avoid duplicates
            $this->requestRepository->deleteBySource($sourceType, $sourceId);

            // Create new approval request using repository
            $request = $this->requestRepository->store([
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'current_step_number' => 1,
                'status' => 'PENDING',
            ]);

            // Save resolved dynamic approvers using repository
            foreach ($dynamicApprovers as $approver) {
                $this->requestUserRepository->store([
                    'request_id' => $request->id,
                    'step_number' => $approver['step_number'],
                    'user_id' => $approver['user_id'],
                ]);
            }

            return $request->toArray();
        });
    }

    /**
     * Check if a specific user is authorized to approve the current step of a document.
     */
    public function canApprove(string $sourceType, int $sourceId, int $userId): bool
    {
        $request = $this->requestRepository->findPending($sourceType, $sourceId);

        if (!$request || $request->status !== 'PENDING') {
            return false;
        }

        $currentStep = $request->current_step_number;

        // Find approval rule for the active step using repository
        $rule = $this->ruleRepository->findBySourceAndStep($sourceType, $currentStep);

        if (!$rule) {
            return false;
        }

        switch ($rule->approver_type) {
            case 'USER':
                // Check if user matches the pre-configured fixed user
                return $userId === (int) $rule->approver_target_id;

            case 'DYNAMIC_USER':
                // Check if user is the assigned dynamic approver for this request instance using repository
                return $this->requestUserRepository->existsForStep($request->id, $currentStep, $userId);

            case 'ROLE':
                // Fetch user's UUID from the core users table
                $user = DB::table('users')->where('id', $userId)->first();
                if (!$user || !isset($user->uuid)) {
                    return false;
                }

                // Retrieve assigned roles from Employee module client
                $userRoleIds = $this->employeeClient->getRoleIdsByEmployeeUuid($user->uuid);
                return in_array((int) $rule->approver_target_id, $userRoleIds);

            default:
                return false;
        }
    }

    /**
     * Approve the current step of a document.
     */
    public function approve(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array
    {
        return DB::transaction(function () use ($sourceType, $sourceId, $userId, $comment) {
            $request = $this->requestRepository->findPending($sourceType, $sourceId);

            if (!$request) {
                throw new NotFoundHttpException('Approval request not found.');
            }

            if (!$this->canApprove($sourceType, $sourceId, $userId)) {
                throw new AccessDeniedHttpException('You are not authorized to approve this step.');
            }

            $currentStep = $request->current_step_number;

            // Log action in history using repository
            $this->historyRepository->store([
                'request_id' => $request->id,
                'step_number' => $currentStep,
                'approver_user_id' => $userId,
                'status' => 'APPROVED',
                'comment' => $comment,
            ]);

            // Check if there is a next step using repository
            $nextStepExists = $this->ruleRepository->stepExists($sourceType, $currentStep + 1);

            if ($nextStepExists) {
                // Advance to next step using repository
                $updatedRequest = $this->requestRepository->updateStep($request->id, $currentStep + 1);
            } else {
                // Final step approved, set request to APPROVED using repository
                $updatedRequest = $this->requestRepository->updateStatus($request->id, 'APPROVED');

                // Update the source target document status polymorphically
                $approvable = $request->approvable;
                if ($approvable) {
                    $finalStatus = ($sourceType === 'VENDOR_ACTIVATION') ? 'ACTIVE' : 'APPROVED';
                    $approvable->update(['status' => $finalStatus]);
                }
            }

            return $updatedRequest->toArray();
        });
    }

    /**
     * Reject a document.
     */
    public function reject(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array
    {
        return DB::transaction(function () use ($sourceType, $sourceId, $userId, $comment) {
            $request = $this->requestRepository->findPending($sourceType, $sourceId);

            if (!$request) {
                throw new NotFoundHttpException('Approval request not found.');
            }

            if (!$this->canApprove($sourceType, $sourceId, $userId)) {
                throw new AccessDeniedHttpException('You are not authorized to perform action on this step.');
            }

            // Log rejection using repository
            $this->historyRepository->store([
                'request_id' => $request->id,
                'step_number' => $request->current_step_number,
                'approver_user_id' => $userId,
                'status' => 'REJECTED',
                'comment' => $comment,
            ]);

            // Set request and target document status to REJECTED using repository
            $updatedRequest = $this->requestRepository->updateStatus($request->id, 'REJECTED');

            $approvable = $request->approvable;
            if ($approvable) {
                $approvable->update(['status' => 'REJECTED']);
            }

            return $updatedRequest->toArray();
        });
    }

    /**
     * Set a document to revision status.
     */
    public function revision(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array
    {
        return DB::transaction(function () use ($sourceType, $sourceId, $userId, $comment) {
            $request = $this->requestRepository->findPending($sourceType, $sourceId);

            if (!$request) {
                throw new NotFoundHttpException('Approval request not found.');
            }

            if (!$this->canApprove($sourceType, $sourceId, $userId)) {
                throw new AccessDeniedHttpException('You are not authorized to perform action on this step.');
            }

            // Log revision using repository
            $this->historyRepository->store([
                'request_id' => $request->id,
                'step_number' => $request->current_step_number,
                'approver_user_id' => $userId,
                'status' => 'REVISION',
                'comment' => $comment,
            ]);

            // Set request and target document status to REVISION using repository
            $updatedRequest = $this->requestRepository->updateStatus($request->id, 'REVISION');

            $approvable = $request->approvable;
            if ($approvable) {
                $approvable->update(['status' => 'REVISION']);
            }

            return $updatedRequest->toArray();
        });
    }
}

?>
