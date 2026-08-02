<?php

namespace Modules\Vendor\Impl\Validations;

use Core\DataValidation;

class VendorValidation extends DataValidation
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'code' => ['required', 'string'],
            'email' => ['required', 'email'],
            'pic' => ['nullable', 'string'],
            'npwp' => ['required', 'string'],
            'bentuk_usaha_id' => ['nullable', 'integer'],
            'badan_usaha_id' => ['nullable', 'integer'],
            'kegiatan_usaha_id' => ['nullable', 'integer'],
            'jenis_kegiatan_usaha_id' => ['nullable', 'integer'],
            'country_id' => ['required', 'integer'],
            'province_id' => ['required', 'integer'],
            'city_id' => ['required', 'integer'],
            'pos_code' => ['required', 'string'],
            'address' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'telp' => ['nullable', 'string'],
            'website' => ['nullable', 'string'],
            'currency' => ['nullable', 'string'],
            'director_name' => ['nullable', 'string'],
            'telp_pic' => ['nullable', 'string'],
            'vendor_group' => ['nullable', 'string'],
            'status_rekanan' => ['required', 'string'],
            'status_skt' => ['required', 'string'],
            'tahap' => ['required', 'string'],
            'status' => ['required', 'string'],
            'dynamic_approvers' => ['nullable', 'array'],
            'dynamic_approvers.*.step_number' => ['required_with:dynamic_approvers', 'integer'],
            'dynamic_approvers.*.user_id' => ['required_with:dynamic_approvers', 'integer', 'exists:users,id'],
        ];
    }
}

?>
