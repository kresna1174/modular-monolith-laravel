<?php

namespace Modules\MasterData\Impl\Repositories\Interfaces;

interface ProvinceRepositoryInterface
{
    public function model();

    public function findByCountryUuid(string $countryUuid);
}

?>
