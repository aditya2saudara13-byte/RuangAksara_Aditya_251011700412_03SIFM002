<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fitur yang sudah dibuang
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('personal_access_tokens');

        // Hapus buku dobel: sisakan satu baris (id terkecil) per judul
        $keep = DB::table('books')
            ->selectRaw('MIN(id) as id')
            ->groupBy('title')
            ->pluck('id');

        DB::table('books')->whereNotIn('id', $keep)->delete();
    }

    public function down(): void
    {
        // Pembersihan data, tidak perlu dibalik
    }
};