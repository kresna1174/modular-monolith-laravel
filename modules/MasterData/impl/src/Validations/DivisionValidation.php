<?php

namespace Modules\MasterData\Impl\Validations;

use Core\DataValidation;

class DivisionValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'code' => ['required'],
            'description' => ['required'],
        ];
    }
}

?>
