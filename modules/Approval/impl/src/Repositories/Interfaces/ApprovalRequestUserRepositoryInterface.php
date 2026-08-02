<?php

namespace Modules\Approval\Impl\Repositories\Interfaces;

interface ApprovalRequestUserRepositoryInterface
{
    public function store(array $data);

    public function existsForStep(int $requestId, int $stepNumber, int $userId): bool;
}

?>
