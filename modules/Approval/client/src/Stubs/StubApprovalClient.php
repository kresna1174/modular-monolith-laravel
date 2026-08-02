<?php

namespace Modules\Approval\Client\Stubs;

use Modules\Approval\Client\ApprovalClientInterface;

class StubApprovalClient implements ApprovalClientInterface
{
    public function initiate(string $sourceType, int $sourceId, array $dynamicApprovers = []): array
    {
        return ['status' => 'PENDING', 'current_step' => 1];
    }

    public function canApprove(string $sourceType, int $sourceId, int $userId): bool
    {
        return true;
    }

    public function approve(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array
    {
        return ['status' => 'APPROVED'];
    }

    public function reject(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array
    {
        return ['status' => 'REJECTED'];
    }

    public function revision(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array
    {
        return ['status' => 'REVISION'];
    }
}

?>
