<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->foreignId('topik_penelitian_id')
                ->nullable()
                ->constrained('topik_penelitian_0292')
                ->nullOnDelete();
            $table->string('kepakaran')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropConstrainedForeignId('topik_penelitian_id');
        });
    }
};