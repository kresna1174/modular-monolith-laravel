<?php

namespace Modules\Procurement\Client\Events;

class PurchaseOrderCreated
{
    public int $purchaseOrderId;

    public int $vendorId;

    public float $totalAmount;

    public function __construct(int $purchaseOrderId, int $vendorId, float $totalAmount)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        $this->vendorId = $vendorId;
        $this->totalAmount = $totalAmount;
    }
}
