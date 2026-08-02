<?php

namespace Modules\Approval\Client;

interface ApprovalClientInterface
{
    /**
     * Initiate a new approval request for a document.
     */
    public function initiate(string $sourceType, int $sourceId, array $dynamicApprovers = []): array;

    /**
     * Check if a specific user is authorized to approve the current step of a document.
     */
    public function canApprove(string $sourceType, int $sourceId, int $userId): bool;

    /**
     * Approve the current step of a document.
     */
    public function approve(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array;

    /**
     * Reject a document.
     */
    public function reject(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array;

    /**
     * Set a document to revision status.
     */
    public function revision(string $sourceType, int $sourceId, int $userId, ?string $comment = null): array;
}

?>
