<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $table = 'company_profiles';

    protected $fillable = [
        'name', 'about', 'vision', 'mission', 'address', 'phone',
        'email', 'hours', 'instagram', 'shopee', 'tokopedia',
    ];

    // Isi awal = teks yang sebelumnya tertulis langsung di halaman Tentang & Kontak.
    // Satu baris pada "about" = satu paragraf, satu baris pada "mission" = satu poin.
    public const DEFAULTS = [
        'name' => 'RuangAksara',
        'about' => "RuangAksara lahir dari sebuah keyakinan sederhana: setiap buku selalu punya cara untuk menyediakan ruang bagi aksara agar bisa tumbuh dan menginspirasi pembacanya.\n"
            . "Kami hadir bukan sekadar sebagai toko buku online biasa, tapi sebagai teman yang membantumu menemukan bacaan-bacaan berkualitas. Di mana pun kamu berada, akses ke buku favoritmu kini cuma sejauh layar smartphone.",
        'vision' => 'Menjadi toko buku online yang menjadi rujukan pembaca dalam menemukan bacaan yang bermanfaat dan menyenangkan.',
        'mission' => "Menyediakan koleksi buku yang beragam dan terkurasi.\n"
            . "Memberikan kemudahan akses katalog buku secara online.\n"
            . 'Menumbuhkan minat baca di kalangan masyarakat.',
        'address' => 'Jl. Raya Serpong, Tangerang Selatan',
        'phone' => '089525884615',
        'email' => 'aditya20070513@gmail.com',
        'hours' => 'Senin - Minggu, 09.00 - 21.00 WIB',
        'instagram' => 'adityauu_',
        'shopee' => 'RuangAksara_offical',
        'tokopedia' => 'RuangAksaraOf',
    ];

    public static function current(): self
    {
        try {
            return static::first() ?? new static(self::DEFAULTS);
        } catch (\Throwable $e) {
            return new static(self::DEFAULTS);
        }
    }
}