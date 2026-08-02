<?php

namespace Modules\Rbac\Impl\Validations;

use Core\DataValidation;

class MenuValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'route' => ['required', 'string'],
            'icon' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'integer'],
            'permission_id' => ['nullable', 'integer'],
            'order' => ['nullable', 'integer'],
        ];
    }
}

?>
