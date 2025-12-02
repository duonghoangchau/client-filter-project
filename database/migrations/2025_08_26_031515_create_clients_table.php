<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ticket_type')->nullable(); // Kiểu select: vé1, vé2, vé3
            $table->json('events')->nullable(); // Kiểu multichoice: ["sự kiện1", "sự kiện2"]
            $table->string('gender')->nullable(); // Kiểu radio: nam, nữ
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};