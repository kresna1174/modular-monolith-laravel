<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class BadanUsaha extends Model
{
    protected $table = 'badan_usaha';
    protected $fillable = ['uuid', 'name', 'created_by', 'updated_by'];
}

?>
