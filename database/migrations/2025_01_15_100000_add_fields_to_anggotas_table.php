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
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('nama')->after('id');
            $table->string('email')->unique()->after('nama');
            $table->string('password')->after('email');
            $table->string('nim')->nullable()->after('password');
            $table->string('jurusan')->nullable()->after('nim');
            $table->string('no_hp')->nullable()->after('jurusan');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('no_hp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn(['nama', 'email', 'password', 'nim', 'jurusan', 'no_hp', 'status']);
        });
    }
};

