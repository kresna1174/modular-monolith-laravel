<?php

namespace Modules\Procurement\Impl\Services;

use Modules\Procurement\Client\ProcurementClientInterface;
use Modules\Procurement\Impl\Models\PurchaseOrder;

class ProcurementClient implements ProcurementClientInterface
{
    public function getPurchaseOrderById(int $id): ?array
    {
        $po = PurchaseOrder::with('items')->find($id);

        return $po ? $po->toArray() : null;
    }
}
