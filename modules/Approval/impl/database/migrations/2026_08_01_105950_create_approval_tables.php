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
        Schema::create('approval_rules', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('source_type'); // Scoped by document type/module name
            $table->integer('step_number');
            $table->string('name');
            $table->enum('approver_type', ['USER', 'ROLE', 'DYNAMIC_USER']);
            $table->unsignedBigInteger('approver_target_id')->nullable(); // User ID, Role ID, or NULL for dynamic
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['source_type', 'step_number']);
        });

        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->integer('current_step_number')->default(1);
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED', 'REVISION'])->default('PENDING');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['source_type', 'source_id']);
        });

        Schema::create('approval_request_users', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('request_id')->constrained('approval_requests')->cascadeOnDelete();
            $table->integer('step_number');
            $table->unsignedBigInteger('user_id'); // Resolved approver user ID
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['request_id', 'step_number']);
        });

        Schema::create('approval_request_histories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('request_id')->constrained('approval_requests')->cascadeOnDelete();
            $table->integer('step_number');
            $table->unsignedBigInteger('approver_user_id');
            $table->enum('status', ['APPROVED', 'REJECTED', 'REVISION']);
            $table->text('comment')->nullable();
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
        Schema::dropIfExists('approval_request_histories');
        Schema::dropIfExists('approval_request_users');
        Schema::dropIfExists('approval_requests');
        Schema::dropIfExists('approval_rules');
    }
};
