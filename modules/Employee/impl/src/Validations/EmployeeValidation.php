<?php

namespace Modules\Employee\Impl\Validations;

use Core\DataValidation;

class EmployeeValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'code' => ['required'],
            'email' => ['required', 'email'],
            'department_id' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $client = app(\Modules\MasterData\Client\DepartmentClientInterface::class);
                    if (!$client->exists($value)) {
                        $fail("The selected {$attribute} is invalid.");
                    }
                }
            ],
            'position_id' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $client = app(\Modules\MasterData\Client\PositionClientInterface::class);
                    if (!$client->exists($value)) {
                        $fail("The selected {$attribute} is invalid.");
                    }
                }
            ],
            'division_id' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $client = app(\Modules\MasterData\Client\DivisionClientInterface::class);
                    if (!$client->exists($value)) {
                        $fail("The selected {$attribute} is invalid.");
                    }
                }
            ],
            'roles' => ['nullable', 'array'],
            'roles.*' => [
                function ($attribute, $value, $fail) {
                    $client = app(\Modules\MasterData\Client\RoleClientInterface::class);
                    if (!$client->exists($value)) {
                        $fail("The selected role is invalid.");
                    }
                }
            ],
            'password' => ['nullable', 'string', 'min:6'],
        ];
    }
}

?>
