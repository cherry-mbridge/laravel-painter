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
        Schema::create('admins', function (Blueprint $table) {
            $table->id()->comment('内部Primary Key');
            $table->ulid('public_id')->unique()->comment('外部公開用ID');
            $table->string('name', 191)->comment('氏名');
            $table->string('login_id', 191)->unique()->comment('ログインID');
            $table->string('password', 60)->comment('パスワード');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
