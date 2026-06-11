<?php

namespace Modules\Vendor\Impl\Services;

use Modules\Vendor\Client\VendorClientInterface;
use Modules\Vendor\Impl\Models\Vendor;

class VendorClient implements VendorClientInterface
{
    public function getVendorById(int $id): ?array
    {
        $vendor = Vendor::find($id);

        return $vendor ? $vendor->toArray() : null;
    }

    public function isVendorActive(int $id): bool
    {
        $vendor = Vendor::find($id);

        return $vendor ? (bool) $vendor->is_active : false;
    }
}
