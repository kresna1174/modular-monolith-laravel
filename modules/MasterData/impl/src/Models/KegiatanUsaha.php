<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanUsaha extends Model
{
    protected $table = 'kegiatan_usaha';
    protected $fillable = ['uuid', 'name', 'created_by', 'updated_by'];
}

?>
