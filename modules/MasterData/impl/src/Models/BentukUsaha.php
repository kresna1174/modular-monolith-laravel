<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class BentukUsaha extends Model
{
    protected $table = 'bentuk_usaha';
    protected $fillable = ['uuid', 'name', 'created_by', 'updated_by'];
}

?>
