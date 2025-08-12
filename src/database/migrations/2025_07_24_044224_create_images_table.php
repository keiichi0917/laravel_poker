<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();

            $table->unsignedTinyInteger('ref1'); // アクション（OPEN, Facing2〜5BET）
            $table->unsignedTinyInteger('ref2'); // 自分のポジション
            $table->unsignedTinyInteger('ref3'); // 相手のポジション

            $table->string('path'); // ストレージ上の画像パス（例: uploads/xxx.jpg）

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
