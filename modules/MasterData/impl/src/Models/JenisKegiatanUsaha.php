<?php

namespace Modules\MasterData\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKegiatanUsaha extends Model
{
    protected $table = 'jenis_kegiatan_usaha';
    protected $fillable = ['uuid', 'name', 'created_by', 'updated_by'];
}

?>
