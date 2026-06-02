<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ferramentas', function (Blueprint $table) {
            $table->string('image')->nullable()->after('categoria_id');
        });
    }

    public function down(): void
    {
        Schema::table('ferramentas', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};