<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultorias', function (Blueprint $table) {
            $table->string('preco_usd', 30)->nullable()->change();
            $table->string('preco_aoa', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('consultorias')->whereNull('preco_usd')->update(['preco_usd' => '']);
        DB::table('consultorias')->whereNull('preco_aoa')->update(['preco_aoa' => '']);

        Schema::table('consultorias', function (Blueprint $table) {
            $table->string('preco_usd', 30)->nullable(false)->change();
            $table->string('preco_aoa', 50)->nullable(false)->change();
        });
    }
};
