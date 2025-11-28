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
        Schema::table('dataread', function (Blueprint $table) {
            // Asegurar que los campos existan y tengan el tipo correcto
            if (!Schema::hasColumn('dataread', 'dridstation')) {
                $table->bigInteger('dridstation')->after('id');
            }
            if (!Schema::hasColumn('dataread', 'drintensity')) {
                $table->double('drintensity')->after('dridstation');
            }
            if (!Schema::hasColumn('dataread', 'drdistance')) {
                $table->double('drdistance')->after('drintensity');
            }
            if (!Schema::hasColumn('dataread', 'drdatetime')) {
                $table->datetime('drdatetime')->after('drdistance');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
