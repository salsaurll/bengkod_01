<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('obat', function (Blueprint $table) {
            if (!Schema::hasColumn('obat', 'stok')) {
                $table->integer('stok')->default(0);
            }
            if (!Schema::hasColumn('obat', 'stok_minimum')) {
                $table->integer('stok_minimum')->default(5);
            }
        });
    }

    public function down() {
        Schema::table('obat', function (Blueprint $table) {
            $table->dropColumn(['stok','stok_minimum']);
        });
    }
};
