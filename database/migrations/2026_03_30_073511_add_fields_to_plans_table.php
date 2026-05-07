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
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'form_template_id')) {
                $table->foreignId('form_template_id')->nullable()->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('plans', 'key_points')) {
                $table->text('key_points')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropForeign(['form_template_id']);
            $table->dropColumn('form_template_id');
            $table->dropColumn('key_points');
        });
    }
};
