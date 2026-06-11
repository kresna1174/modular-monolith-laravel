<?php

namespace Modules\Commodity\Impl\Services;

use Exception;
use Modules\Commodity\Client\CommodityClientInterface;
use Modules\Commodity\Impl\Models\Commodity;

class CommodityClient implements CommodityClientInterface
{
    public function getCommodityById(int $id): ?array
    {
        $commodity = Commodity::find($id);

        return $commodity ? $commodity->toArray() : null;
    }

    public function checkStock(int $id, int $qty): bool
    {
        $commodity = Commodity::find($id);

        return $commodity && $commodity->stock >= $qty;
    }

    public function reduceStock(int $id, int $qty): void
    {
        $commodity = Commodity::findOrFail($id);
        if ($commodity->stock < $qty) {
            throw new Exception('Stok tidak mencukupi untuk commodity: '.$commodity->name);
        }
        $commodity->decrement('stock', $qty);
    }
}
