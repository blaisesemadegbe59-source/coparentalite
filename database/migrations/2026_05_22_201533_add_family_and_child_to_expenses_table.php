<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {

            $table->foreignId('family_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('child_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {

            $table->dropForeign(['family_id']);
            $table->dropForeign(['child_id']);

            $table->dropColumn('family_id');
            $table->dropColumn('child_id');

        });
    }
};