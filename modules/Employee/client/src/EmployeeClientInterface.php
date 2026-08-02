<?php

namespace Modules\Employee\Client;

interface EmployeeClientInterface
{
    /**
     * Get list of Role IDs assigned to an employee by their UUID.
     *
     * @param string $uuid
     * @return array
     */
    public function getRoleIdsByEmployeeUuid(string $uuid): array;
}

?>
