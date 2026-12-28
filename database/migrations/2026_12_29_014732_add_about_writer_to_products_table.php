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
        Schema::table('products', function (Blueprint $table) {
            $table->longText('secondary_weight')->nullable()->after('weight');
            $table->longText('about_writer')->nullable()->after('description');
            $table->tinyInteger('buy_with_old_price')->default(0)->after('about_writer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('about_writer');
            $table->dropColumn('buy_with_old_price');            
            $table->dropColumn('secondary_weight');            
        });
    }
};
