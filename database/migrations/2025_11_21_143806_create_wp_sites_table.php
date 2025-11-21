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
        Schema::create('wp_sites', function (Blueprint $table) {
            $table->id();
            $table->string('domain')->unique();
            $table->ipAddress('server_ip');
            $table->string('server_user');
            $table->text('server_password');
            $table->text('server_port');
            $table->string('db_name')->unique();
            $table->string('db_user');
            $table->text('db_password');
            $table->tinyInteger('status');
            $table->string('container_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wp_sites');
    }
};
