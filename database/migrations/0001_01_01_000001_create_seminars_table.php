<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
  public function up(): void {
    Schema::create('seminars', function(Blueprint $t){ $t->id(); $t->string('judul'); $t->string('mahasiswa'); $t->string('tempat_pkl'); $t->string('pembimbing')->nullable(); $t->string('penguji')->nullable(); $t->string('tanggal')->nullable(); $t->string('ruang')->default('Ruang Seminar 1'); $t->string('status')->default('Diajukan'); $t->float('nilai')->nullable(); $t->string('predikat')->nullable(); $t->timestamps(); });
    Schema::create('penilaians', function(Blueprint $t){ $t->id(); $t->foreignId('seminar_id')->constrained('seminars'); $t->string('dosen'); $t->float('nilai'); $t->string('predikat'); $t->string('status'); $t->json('detail')->nullable(); $t->timestamps(); });
  }
  public function down(): void { Schema::dropIfExists('penilaians'); Schema::dropIfExists('seminars'); }
};
