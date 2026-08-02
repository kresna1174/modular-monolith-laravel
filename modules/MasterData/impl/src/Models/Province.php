<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'provinces';
    protected $fillable = ['uuid', 'name', 'country_id', 'created_by', 'updated_by'];
}

?>
