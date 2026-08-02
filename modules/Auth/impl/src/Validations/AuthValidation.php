<?php

namespace Modules\Auth\Impl\Validations;

use Core\DataValidation;

class AuthValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'password' => ['required'],
        ];
    }
}

?>
