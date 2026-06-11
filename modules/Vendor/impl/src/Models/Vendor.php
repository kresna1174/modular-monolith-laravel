<?php

namespace Modules\Vendor\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = ['name', 'code', 'email', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
