<?php

namespace Modules\MasterData\Impl\Repositories\Interfaces;

interface CityRepositoryInterface
{
    public function model();

    public function findByCountryAndProvinceUuid(string $countryUuid, string $provinceUuid);
}

?>
