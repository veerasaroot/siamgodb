<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ตารางเก็บข้อมูลเกมหมากล้อม (Go / Weiqi / Baduk game records).
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            // ผู้เล่น
            $table->string('black_player');
            $table->string('black_rank')->nullable();   // เช่น 5d, 3k
            $table->string('white_player');
            $table->string('white_rank')->nullable();

            // รายละเอียดเกม
            $table->string('result')->nullable();        // เช่น B+R, W+3.5, ดำชนะ
            $table->unsignedTinyInteger('board_size')->default(19);
            $table->decimal('komi', 4, 1)->nullable();
            $table->unsignedTinyInteger('handicap')->default(0);

            // การแข่งขัน
            $table->string('event')->nullable();         // รายการแข่งขัน
            $table->string('round')->nullable();
            $table->string('location')->nullable();
            $table->date('played_on')->nullable();

            // บันทึกเกม
            $table->longText('sgf')->nullable();          // SGF game record
            $table->text('description')->nullable();

            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
