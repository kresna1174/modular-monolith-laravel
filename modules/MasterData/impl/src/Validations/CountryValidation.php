<?php

namespace Modules\MasterData\Impl\Validations;

use Core\DataValidation;

class CountryValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'code' => ['nullable', 'string'],
        ];
    }
}

?>
