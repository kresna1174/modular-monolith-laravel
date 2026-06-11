<?php

namespace Modules\Procurement\Client;

interface ProcurementClientInterface
{
    public function getPurchaseOrderById(int $id): ?array;
}
