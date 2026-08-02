<?php

namespace Modules\Auth\Impl\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Auth\Impl\Models\Users;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        Users::create([
            'uuid' => Str::uuid(),
            'name' => 'krisna',
            'email' => 'kresnacahyono7@gmail.com',
            'password' => bcrypt('password123'),
            'created_by' => 0,
            'updated_by' => 0,
        ]);
    }
}
?>
