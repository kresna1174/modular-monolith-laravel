<?php

namespace Modules\Vendor\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Illuminate\Support\Facades\DB;
use Modules\Approval\Client\ApprovalClientInterface;
use Modules\Vendor\Impl\Repositories\Interfaces\VendorRepositoryInterface;
use Modules\Vendor\Impl\Services\Interfaces\VendorServiceInterface;
use Modules\Vendor\Impl\Validations\VendorValidation;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class VendorService extends ResourceManagerService implements ResourceManagerServiceInterface, VendorServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    protected ApprovalClientInterface $approvalClient;

    public function __construct(
        VendorRepositoryInterface $repository,
        ApprovalClientInterface $approvalClient
    ) {
        parent::__construct($repository);
        $this->approvalClient = $approvalClient;
    }

    public function validator($params = [])
    {
        return new VendorValidation($params);
    }

    /**
     * Store and initiate approval request.
     */
    public function store(array $params = [])
    {
        // Set status to PENDING initially to route through approval
        $params['status'] = 'PENDING';

        $this->validator($params)->validate();

        return DB::transaction(function () use ($params) {
            $result = $this->repository->store($params);

            if (!$result) {
                throw new BadRequestException('Failed to create vendor.');
            }

            // Initiate global approval request
            $this->approvalClient->initiate(
                'VENDOR_ACTIVATION',
                $result->id,
                $params['dynamic_approvers'] ?? []
            );

            return $result->fresh();
        });
    }

    /**
     * Process approval status action.
     */
    public function processApprovalAction(int $id, int $userId, string $status, ?string $comment = null): array
    {
        if ($status === 'APPROVED') {
            return $this->approvalClient->approve('VENDOR_ACTIVATION', $id, $userId, $comment);
        } elseif ($status === 'REJECTED') {
            return $this->approvalClient->reject('VENDOR_ACTIVATION', $id, $userId, $comment);
        } else {
            return $this->approvalClient->revision('VENDOR_ACTIVATION', $id, $userId, $comment);
        }
    }
}

?>
