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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();      // ต้องตรงกับชื่อผู้เล่นในเกม (ใช้เชื่อมสถิติ)
            $table->string('rank')->nullable();     // ระดับฝีมือ เช่น 6d, 2k
            $table->string('country')->nullable();  // ประเทศ/สัญชาติ
            $table->string('affiliation')->nullable(); // สังกัด/ชมรม
            $table->unsignedSmallInteger('birth_year')->nullable();
            $table->text('bio')->nullable();        // ประวัติ
            $table->string('avatar_path')->nullable(); // รูปโปรไฟล์ (เก็บใน storage/public)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
