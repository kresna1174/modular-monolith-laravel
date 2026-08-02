<?php

namespace Modules\MasterData\Impl\Validations;

use Core\DataValidation;

class ProvinceValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
        ];
    }
}

?>
