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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('category', [
                'listrik',
                'ac',
                'proyektor',
                'furnitur',
                'air',
                'jaringan',
                'lainnya',
            ]);
            $table->enum('priority', ['rendah', 'sedang', 'tinggi'])->default('sedang');
            $table->enum('status', ['baru', 'diproses', 'selesai', 'ditolak'])->default('baru');
            $table->foreignId('duplicate_of')->nullable()->constrained('reports')->nullOnDelete();
            $table->timestamps();

            $table->index(['location_id', 'category', 'status', 'created_at'], 'reports_duplicate_lookup_idx');
            $table->index(['status', 'priority']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
