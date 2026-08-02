<?php

namespace Modules\MasterData\Impl\Validations;

use Core\DataValidation;

class DepartmentValidation extends DataValidation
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
