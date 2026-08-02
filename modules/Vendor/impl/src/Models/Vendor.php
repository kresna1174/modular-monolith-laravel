<?php

namespace Modules\Vendor\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = 'vendors';
    protected $fillable = [
        'uuid',
        'name',
        'code',
        'email',
        'pic',
        'npwp',
        'bentuk_usaha_id',
        'badan_usaha_id',
        'kegiatan_usaha_id',
        'jenis_kegiatan_usaha_id',
        'country_id',
        'province_id',
        'city_id',
        'pos_code',
        'address',
        'latitude',
        'longitude',
        'telp',
        'website',
        'currency',
        'director_name',
        'telp_pic',
        'vendor_group',
        'status_rekanan',
        'status_skt',
        'tahap',
        'status',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;
}

?>
