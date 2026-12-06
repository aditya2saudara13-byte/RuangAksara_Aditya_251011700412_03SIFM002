<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $books = [
            [
                'title' => 'Bumi',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 89000,
                'image' => 'bumi.jpg',
                'description' => 'Kisah dalam buku pertama (ke-1) ini bermula ketika Raib, seorang remaja 15 tahun 
                yang memiliki kemampuan menghilang, diserang oleh makhluk misterius dari dunia lain. 
                Ia diselamatkan oleh Miss Selena (guru matematikanya) dan dua teman sekelasnya: Seli 
                (yang bisa mengeluarkan petir) dan Ali (si genius yang eksentrik). Mereka terlempar ke Klan Bulan, 
                dunia paralel yang berjalan berdampingan dengan Bumi, dan harus berhadapan dengan Tamus, sosok ambisius yang 
                ingin menguasai dunia paralel.',
            ],
            [
                'title' => 'Bulan',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 89000,
                'image' => 'bulan.jpg',
                'description' => 'Sebagai buku ke-2 dalam seri ini, ceritanya berlanjut setelah 
                mereka kembali dari Klan Bulan. Ketiganya mendapat misi diplomasi ke Klan Matahari, 
                klan yang penuh dengan petarung tangguh dan sihir alam. Namun, niat baik ini berubah menjadi 
                ajang sabung nyawa ketika mereka terjebak dalam Festival Bunga Matahari. Mereka harus berlomba 
                melintasi hutan berbahaya, menghadapi monster buas, dan mencegah kudeta kekuasaan di klan tersebut.',
            ],
            [
                'title' => 'Matahari',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 89000,
                'image' => 'matahari.jpg',
                'description' => 'Buku ke-3 dalam seri Bumi. Didorong oleh rasa penasaran Ali yang tak terbendung, 
                petualangan di buku ini membawa ketiganya diam-diam menyelinap dan menemukan Klan Bintang, klan dengan 
                teknologi yang jauh lebih maju dari Bumi, yang letaknya berada di perut bumi. Mereka menemukan fakta 
                mengejutkan bahwa petinggi Klan Bintang berniat menghancurkan "Klan Permukaan" demi menguasai sumber daya.',
            ],
            [
                'title' => 'Bintang',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 95000,
                'image' => 'bintang.jpg',
                'description' => 'Melanjutkan akhir yang menggantung sebelumnya, buku ke-4 ini menceritakan Raib, Seli,
                 dan Ali yang kini menjadi buronan di Klan Bintang. Mereka harus berpacu dengan waktu untuk menemukan 
                 pasak bumi dan mencegah Sekretaris Dewan Kota Klan Bintang meledakkan gunung berapi purba yang akan 
                 memusnahkan miliaran nyawa di Klan Bumi.',
            ],
            [
                'title' => 'Ceros dan Batozar',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 99000,
                'image' => 'ceros.jpg',
                'description' => 'Menempati urutan buku ke-5, seri ini berisi dua kisah pertengahan (spin-off). Bagian 
                pertama menceritakan petualangan mereka di lorong kuno Klan Bumi menghadapi Ceroz, monster raksasa dengan 
                dua kepribadian. Bagian kedua memperkenalkan Batozar (Master B), seorang pengintai nomor satu dari Klan 
                Bulan yang sedang buron dan menyimpan luka masa lalu yang mendalam.',
            ],
            [
                'title' => 'Komet',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 95000,
                'image' => 'komet.jpg',
                'description' => 'Dalam buku ke-6 ini, ketiga sahabat berlayar di dunia air Klan Komet, mencari
                 pulau legendaris yang tersembunyi. Mereka berpacu melawan Si Tanpa Mahkota, penjahat 
                 paling berbahaya dari Klan Bulan yang telah bebas dari penjara dan ingin menguasai pusaka terkuat di dunia paralel.',
            ],
            [
                'title' => 'Komet Minor',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 92000,
                'image' => 'komet-minor.jpg',
                'description' => 'Pertarungan puncak melawan Si Tanpa Mahkota berlanjut di buku ke-7 ini. Raib, 
                Seli, dan Ali yang kini berada di Klan Komet Minor bergabung dengan para pemburu elit (Batozar) 
                untuk menghentikan ambisi Si Tanpa Mahkota sebelum ia berhasil menggunakan pusaka rahasia yang bisa 
                mengendalikan seluruh klan.',
            ],
            [
                'title' => 'Selena',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 90000,
                'image' => 'selena.jpg',
                'description' => 'Merupakan buku ke-8, kisah ini mundur sebagai prekuel yang menceritakan masa lalu 
                Miss Selena di Akademi Bayangan Tingkat Tinggi (ABTT) di Klan Bulan. Pembaca akan melihat bagaimana 
                Selena muda melatih bakat intainya, persahabatannya dengan Mata dan Tazk, serta awal mula mengapa ia 
                dikirim ke Klan Bumi untuk mengawasi Raib.',
            ],
            [
                'title' => 'Nebula',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 95000,
                'image' => 'nebula.jpg',
                'description' => 'Sebagai lanjutan langsung dari Selena, buku ke-9 ini mengungkap petualangan Selena, 
                Mata, dan Tazk saat mereka menjalani tugas akhir ke Klan Nebula. Di sinilah misteri terbesar mulai 
                terkuak—termasuk insiden tragis yang melibatkan pusaka bunga matahari, dan rahasia asal-usul orang tua
                 kandung Raib.',
            ],
            [
                'title' => 'Si Putih',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'genre' => 'Fantasi',
                'price' => 99000,
                'image' => 'si-putih.jpg',
                'description' => 'Buku ke-10 ini berfokus pada Si Putih, kucing kesayangan Raib. Kisahnya mundur ke 
                 lalu di Klan Polaris, mengisahkan N-ou (pemilik asli Si Putih) dan perjuangannya bertahan hidup di 
                 tengah pandemi virus mematikan yang menghancurkan klan tersebut.',
            ],
            [
                'title' => 'Lumpu',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 99000,
                'image' => 'lumpu.jpg',
                'description' => 'Kembali ke masa kini pada buku ke-11, Raib, Seli, dan Ali mengetahui bahwa Miss Selena 
                disandera oleh Lumpu, seorang petarung misterius dari Klan Nebula yang memiliki teknik menakutkan: 
                melumpuhkan kekuatan dunia paralel siapa pun. Mereka harus menyusun strategi tanpa bisa mengandalkan kekuatan utama mereka.',
            ],
            [
                'title' => 'Bibi Gill',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 99000,
                'image' => 'bibi.jpg',
                'description' => 'Sebagai buku ke-12, cerita kembali menjadi prekuel yang mengisahkan masa lalu Bibi Gill, 
                guru pengintai di ABTT yang juga muncul di buku Lumpu. Kisah kelam ini menceritakan bagaimana ia bertransformasi 
                dari seorang anak biasa menjadi petarung paling ditakuti, dan tragedi yang membuatnya dikutuk dengan bayangan iblis.',
            ],
            [
                'title' => 'Sagaras',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 105000,
                'image' => 'sagaras.jpg',
                'description' => 'Petualangan di buku ke-13 ini bergeser ke misteri keluarga Ali. Ketiganya melakukan perjalanan berbahaya
                 ke Klan Sagaras, klan para ksatria elit dengan pertahanan paling absolut, untuk mencari tahu siapa sebenarnya ayah dan ibu 
                 kandung Ali.',
            ],
            [
                'title' => 'Matahari Minor',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 105000,
                'image' => 'matahari-minor.jpg',
                'description' => 'Fokus cerita pada buku ke-14 ini berpusat pada Seli. Setelah berbagai pertempuran yang mengorbankan 
                Ily (pemuda Klan Matahari yang berubah wujud), Seli dan teman-temannya harus pergi ke Klan Matahari Minor untuk mencari 
                cara memulihkan Ily dan menghadapi ancaman baru dari faksi pemberontak klan tersebut.',
            ],
            [
                'title' => 'Ily',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 105000,
                'image' => 'ily.jpg',
                'description' => 'Menjadi buku ke-15, kisah ini melanjutkan petualangan dari Matahari Minor yang berpusat pada 
                pemulihan serta perjalanan Ily, sekaligus memperdalam dinamika persahabatan antara klan saat dunia paralel kembali
                 menghadapi guncangan konspirasi besar.',
            ],
            [
                'title' => 'Aldebaran',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 105000,
                'image' => 'aldebaran.jpg',
                'description' => 'Memasuki buku ke-16 dalam seri ini, cerita membawa Raib, Seli, dan Ali pada petualangan yang
                 semakin berskala kosmik. Setelah berbagai konspirasi besar yang mengancam keseimbangan dunia paralel, 
                 mereka kini harus berhadapan dengan misteri dari Klan Aldebaran—sebuah klan yang menyimpan kekuatan kuno dan 
                 rahasia besar yang selama ini tersembunyi jauh dari jangkauan klan-klan utama lainnya.',
            ],
            [
                'title' => 'Hana-Tara-Hata',
                'author' => 'Tere Liye',
                'publisher' => 'Sabak Grip',
                'genre' => 'Fantasi',
                'price' => 105000,
                'image' => 'hana.jpg',
                'description' => 'Buku ketujuh belas dari serial Bumi. Merupakan kisah spin-off yang berfokus pada Hana, 
                wanita dari Klan Matahari yang memiliki kemampuan unik ratusan tahun sebelum kedatangan Raib, Seli, dan Ali.',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(['title' => $book['title']], $book);
        }
    }
}