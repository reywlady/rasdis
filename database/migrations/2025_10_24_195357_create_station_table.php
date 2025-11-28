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
        Schema::create('station', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('stidstation_pri')->nullable();
            $table->string('stname_pri' , 12)->nullable();
            $table->bigInteger('stidusr');
            $table->string('stname' , 12);
            $table->string('stalias' , 45);
            $table->double('stxx');
            $table->double('styy');
            $table->double('stzz');
            $table->string('stcoddane' , 5);
            $table->string('stcodpostal');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('station');
    }
};
