<?php

namespace Modules\MasterData\Impl\Validations;

use Core\DataValidation;

class JenisKegiatanUsahaValidation extends DataValidation
{
    public function rules(): array
    {
        return ['name' => ['required', 'string']];
    }
}

?>
