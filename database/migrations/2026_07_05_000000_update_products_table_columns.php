<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // අපි කෝඩ් එකේ පාවිච්චි කරපු නම් වලට Database එකේ Columns වල නම් වෙනස් කරනවා
            $table->renameColumn('stock_quantity', 'stock');
            $table->boolean('is_active')->default(true)->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('stock', 'stock_quantity');
            $table->dropColumn('is_active');
        });
    }
};
