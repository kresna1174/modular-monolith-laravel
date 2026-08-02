<?php

namespace Modules\Approval\Impl\Repositories\Interfaces;

interface ApprovalRuleRepositoryInterface
{
    public function findBySourceAndStep(string $sourceType, int $stepNumber);

    public function stepExists(string $sourceType, int $stepNumber): bool;
}

?>
