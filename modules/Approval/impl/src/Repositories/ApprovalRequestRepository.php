<?php

namespace Modules\Approval\Impl\Repositories;

use Core\Auth;
use Illuminate\Support\Str;
use Modules\Approval\Impl\Models\ApprovalRequest;
use Modules\Approval\Impl\Repositories\Interfaces\ApprovalRequestRepositoryInterface;

class ApprovalRequestRepository implements ApprovalRequestRepositoryInterface
{
    public function findPending(string $sourceType, int $sourceId)
    {
        return ApprovalRequest::where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->first();
    }

    public function store(array $data)
    {
        $data['uuid'] = $data['uuid'] ?? (string) Str::uuid();
        $data['created_by'] = $data['created_by'] ?? (Auth::user()?->id ?? 0);
        return ApprovalRequest::create($data);
    }

    public function updateStep(int $requestId, int $nextStep)
    {
        $request = ApprovalRequest::find($requestId);
        if ($request) {
            $request->update([
                'current_step_number' => $nextStep,
                'updated_by' => Auth::user()?->id ?? 0,
            ]);
            return $request->fresh();
        }
        return null;
    }

    public function updateStatus(int $requestId, string $status)
    {
        $request = ApprovalRequest::find($requestId);
        if ($request) {
            $request->update([
                'status' => $status,
                'updated_by' => Auth::user()?->id ?? 0,
            ]);
            return $request->fresh();
        }
        return null;
    }

    public function deleteBySource(string $sourceType, int $sourceId)
    {
        return ApprovalRequest::where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->delete();
    }
}

?>
