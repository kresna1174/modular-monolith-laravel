<?php

namespace Modules\Vendor\Client;

interface VendorClientInterface
{
    public function getVendorById(int $id): ?array;

    public function isVendorActive(int $id): bool;
}
