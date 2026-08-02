<?php

namespace Modules\Approval\Impl\Repositories;

use Core\Auth;
use Illuminate\Support\Str;
use Modules\Approval\Impl\Models\ApprovalRule;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRuleRepositoryInterface;

class ApprovalRuleRepository implements ApprovalRuleRepositoryInterface
{
    public function findBySourceAndStep(string $sourceType, int $stepNumber)
    {
        return ApprovalRule::where('source_type', $sourceType)
            ->where('step_number', $stepNumber)
            ->first();
    }

    public function stepExists(string $sourceType, int $stepNumber): bool
    {
        return ApprovalRule::where('source_type', $sourceType)
            ->where('step_number', $stepNumber)
            ->exists();
    }

    public function store(array $data)
    {
        $data['uuid'] = $data['uuid'] ?? (string) Str::uuid();
        $data['created_by'] = $data['created_by'] ?? (Auth::user()?->id ?? 0);
        return ApprovalRule::create($data);
    }
}

?>
