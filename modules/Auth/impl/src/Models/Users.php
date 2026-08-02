<?php

namespace Modules\Auth\Impl\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    const TYPE_USER = 'USER';
    const TYPE_VENDOR = 'VENDOR';

    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}

?>
