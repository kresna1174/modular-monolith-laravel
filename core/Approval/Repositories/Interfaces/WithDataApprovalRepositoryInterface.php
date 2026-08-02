<?php

namespace Core\Approval\Repositories\Interfaces;

interface WithDataApprovalRepositoryInterface
{
    public function querySetWithApproval($querySet, string $table);
}