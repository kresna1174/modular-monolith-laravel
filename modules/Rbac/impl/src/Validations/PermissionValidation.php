<?php

namespace Modules\Rbac\Impl\Validations;

use Core\DataValidation;

class PermissionValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ];
    }
}

?>
