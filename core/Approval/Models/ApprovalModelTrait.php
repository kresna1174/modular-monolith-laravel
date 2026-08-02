<?php

namespace Core\Approval\Models;

trait ApprovalModelTrait
{

    public function approval()
    {
        return ApprovalRequest::where('ref', get_class($this))
            ->where('ref_id', $this->getKey())
            ->first();
    }
}