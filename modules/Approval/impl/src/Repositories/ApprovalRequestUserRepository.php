<?php

namespace Modules\Approval\Impl\Repositories;

use Core\Auth;
use Illuminate\Support\Str;
use Modules\Approval\Impl\Models\ApprovalRequestUser;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestUserRepositoryInterface;

class ApprovalRequestUserRepository implements ApprovalRequestUserRepositoryInterface
{
    public function store(array $data)
    {
        $data['uuid'] = $data['uuid'] ?? (string) Str::uuid();
        $data['created_by'] = $data['created_by'] ?? (Auth::user()?->id ?? 0);
        return ApprovalRequestUser::create($data);
    }

    public function existsForStep(int $requestId, int $stepNumber, int $userId): bool
    {
        return ApprovalRequestUser::where('request_id', $requestId)
            ->where('step_number', $stepNumber)
            ->where('user_id', $userId)
            ->exists();
    }
}

?>
