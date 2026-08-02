<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'cities';
    protected $fillable = ['uuid', 'name', 'province_id', 'created_by', 'updated_by'];
}

?>
