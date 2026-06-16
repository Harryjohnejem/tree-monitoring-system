<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trees', function (Blueprint $table) {
            // I-check muna kung existing ang columns bago i-add
            if (!Schema::hasColumn('trees', 'scientific_name')) {
                $table->string('scientific_name')->nullable()->after('species');
            }
            if (!Schema::hasColumn('trees', 'age')) {
                $table->integer('age')->nullable()->after('description');
            }
            if (!Schema::hasColumn('trees', 'height')) {
                $table->decimal('height', 5, 2)->nullable()->after('age');
            }
            if (!Schema::hasColumn('trees', 'health_status')) {
                $table->string('health_status')->default('healthy')->after('height');
            }
        });
    }

    public function down(): void
    {
        Schema::table('trees', function (Blueprint $table) {
            $table->dropColumn([
                'scientific_name',
                'age',
                'height',
                'health_status'
            ]);
        });
    }
};
