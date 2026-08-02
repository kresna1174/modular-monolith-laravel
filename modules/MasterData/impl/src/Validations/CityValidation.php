<?php

namespace Modules\MasterData\Impl\Validations;

use Core\DataValidation;

class CityValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'province_id' => ['required', 'integer', 'exists:provinces,id'],
        ];
    }
}

?>
