<?php

namespace Modules\Approval\Impl\Repositories\Interfaces;

interface ApprovalRequestRepositoryInterface
{
    public function findPending(string $sourceType, int $sourceId);

    public function store(array $data);

    public function updateStep(int $requestId, int $nextStep);

    public function updateStatus(int $requestId, string $status);

    public function deleteBySource(string $sourceType, int $sourceId);
}

?>
