<?php

namespace Modules\Approval\Impl\Repositories;

use Core\Auth;
use Illuminate\Support\Str;
use Modules\Approval\Impl\Models\ApprovalRequestHistory;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestHistoryRepositoryInterface;

class ApprovalRequestHistoryRepository implements ApprovalRequestHistoryRepositoryInterface
{
    public function store(array $data)
    {
        $data['uuid'] = $data['uuid'] ?? (string) Str::uuid();
        $data['created_by'] = $data['created_by'] ?? (Auth::user()?->id ?? 0);
        return ApprovalRequestHistory::create($data);
    }
}

?>
