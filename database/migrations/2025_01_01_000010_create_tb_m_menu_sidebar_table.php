<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TB_M_MENU_SIDEBAR', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()
                ->constrained('TB_M_MENU_SIDEBAR')->nullOnDelete();
            $table->string('name');
            $table->string('route')->nullable();      // nama route, ex: master-user.index
            $table->string('icon')->nullable();        // ex: heroicon-o-users
            $table->string('permission_name')->nullable(); // menu tampil jika user punya permission ini
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TB_M_MENU_SIDEBAR');
    }
};
