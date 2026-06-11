<?php

namespace Modules\Commodity\Client;

interface CommodityClientInterface
{
    public function getCommodityById(int $id): ?array;

    public function checkStock(int $id, int $qty): bool;

    public function reduceStock(int $id, int $qty): void;
}
