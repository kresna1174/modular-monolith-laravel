<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('code');
            $table->string('email');
            $table->string('pic')->nullable();
            $table->string('npwp');
            $table->unsignedBigInteger('bentuk_usaha_id')->nullable();
            $table->unsignedBigInteger('badan_usaha_id')->nullable();
            $table->unsignedBigInteger('kegiatan_usaha_id')->nullable();
            $table->unsignedBigInteger('jenis_kegiatan_usaha_id')->nullable();
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('province_id');
            $table->unsignedBigInteger('city_id');
            $table->string('pos_code');
            $table->text('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('telp')->nullable();
            $table->string('website')->nullable();
            $table->string('currency')->nullable();
            $table->string('director_name')->nullable();
            $table->string('telp_pic')->nullable();
            $table->string('vendor_group')->nullable();
            $table->string('status_rekanan');
            $table->string('status_skt');
            $table->string('tahap');
            $table->string('status');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
