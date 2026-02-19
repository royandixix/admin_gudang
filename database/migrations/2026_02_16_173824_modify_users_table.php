<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // rename name -> nama
            $table->renameColumn('name', 'nama');

            // hapus email_verified_at saja
            $table->dropColumn('email_verified_at');

            // ubah role jadi enum
            $table->enum('role', ['Super Admin', 'Admin'])->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->renameColumn('nama', 'name');

            $table->timestamp('email_verified_at')->nullable();

            $table->dropColumn('role');
        });
    }
};
