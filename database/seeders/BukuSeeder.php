<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('buku')->insert([
            [
                'cover' => '654e505d7eda4.jpg',
                'id_buku' => 'bis01',
                'kategori' => 'bisnis',
                'judul' => 'Bussiness is fun',
                'pengarang' => 'Coach yohannes g pauly',
                'penerbit' => 'Rejove',
                'tahun_terbit' => '2016-11-10',
                'jumlah_halaman' => 500,
                'buku_deskripsi' => '7 strategi untuk membangun bisnis',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e62742ef40.jpg',
                'id_buku' => 'bis02',
                'kategori' => 'bisnis',
                'judul' => 'Digital Marketing Strategy',
                'pengarang' => 'Simon kings north',
                'penerbit' => '-',
                'tahun_terbit' => '2023-11-11',
                'jumlah_halaman' => 250,
                'buku_deskripsi' => 'Belajar strategi pemasaran digital',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4dc4dc0c6.jpg',
                'id_buku' => 'fil01',
                'kategori' => 'filsafat',
                'judul' => 'Filosofi Teras',
                'pengarang' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => '2018-11-26',
                'jumlah_halaman' => 320,
                'buku_deskripsi' => 'Filosofi Teras adalah sebuah buku pengantar filsafat Stoa yang dibuat khusus sebagai panduan moral anak muda. Buku ini ditulis untuk menjawab permasalahan tentang tingkat kekhawatiran yang cukup tinggi dalam skala nasional, terutama yang dialami oleh anak muda.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4f5e85f75.jpg',
                'id_buku' => 'fil02',
                'kategori' => 'filsafat',
                'judul' => 'Sejarah dunia yang disembunyikan',
                'pengarang' => 'Jonathan Black',
                'penerbit' => '-',
                'tahun_terbit' => '2007-11-10',
                'jumlah_halaman' => 633,
                'buku_deskripsi' => 'Banyak orang mengatakan bahwa sejarah ditulis oleh para pemenang. Hal ini sama sekali tak mengejutkan alias wajar belaka. Tetapi, bagaimana jika sejarah—atau apa yang kita ketahui sebagai sejarah—ditulis oleh orang yang salah?',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e48e1a1680.jpg',
                'id_buku' => 'inf01',
                'kategori' => 'informatika',
                'judul' => 'Dasar dasar pemrogramman web',
                'pengarang' => 'Sandhika Galih',
                'penerbit' => 'Inkara',
                'tahun_terbit' => '2023-10-18',
                'jumlah_halaman' => 414,
                'buku_deskripsi' => 'Website di era sekarang sudah menjadi kebutuhan utama yang tidak bisa diabaikan. Seluruh sektor bisnis atau edukasi dapat memanfaatkan website sebagai alat untuk promosi, tukar informasi, dan lainnya. Berdasarkan data dari World Wide Web Technology Surveys, dari seluruh website yang aktif, 88.2% menggunakan HTML dan 95.6% menggunakan CSS. Buku ini membahas tuntas mengenai HTML dan CSS sebagai fondasi dalam pembuatan website serta dilengkapi dengan Studi Kasus yang Relevan dan sesuai trend.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4a1c80441.jpg',
                'id_buku' => 'inf02',
                'kategori' => 'informatika',
                'judul' => 'Kursus Mandiri Python',
                'pengarang' => 'Budi Raharjo',
                'penerbit' => 'Informatika',
                'tahun_terbit' => '2022-05-10',
                'jumlah_halaman' => 550,
                'buku_deskripsi' => 'Belajar pemrogramman python dengan 5 tahapan yaitu : 
1. Dasar dasar python
2. PBO(OOP)
3. Eksplorasi Pustaka
4. SQL & MySql
5. Pemrogramman GUI',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4b44d4d0e.png',
                'id_buku' => 'inf03',
                'kategori' => 'informatika',
                'judul' => 'Pemrogramman Javascript Dan NodeJS untuk teknologi web',
                'pengarang' => 'Budi Raharjo',
                'penerbit' => 'Informatika',
                'tahun_terbit' => '2022-09-16',
                'jumlah_halaman' => 500,
                'buku_deskripsi' => 'Panduan membuat sistem aplikasi berbasis web dengan javascript dan nodeJs',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4c1154bdd.jpg',
                'id_buku' => 'inf04',
                'kategori' => 'informatika',
                'judul' => 'Panduan Dasar ubuntu untuk pemula',
                'pengarang' => 'Muhammad Ulil Fahri',
                'penerbit' => 'Informatika',
                'tahun_terbit' => '2017-11-10',
                'jumlah_halaman' => 404,
                'buku_deskripsi' => 'Panduan awal ubuntu untuk pemula',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4cd06e0de.jpeg',
                'id_buku' => 'inf05',
                'kategori' => 'informatika',
                'judul' => 'Belajar dasar Pemrogramman C++',
                'pengarang' => 'Muhammad Taufik Dwi Putra',
                'penerbit' => 'Informatika',
                'tahun_terbit' => '2018-11-10',
                'jumlah_halaman' => 512,
                'buku_deskripsi' => 'Panduan dasar belajar pemrogramman C++ untuk pemula',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e3d8b359df.jpg',
                'id_buku' => 'nov01',
                'kategori' => 'novel',
                'judul' => 'Dunia Sophie',
                'pengarang' => 'Jostein Gardeer',
                'penerbit' => 'Mizan',
                'tahun_terbit' => '1996-11-10',
                'jumlah_halaman' => 800,
                'buku_deskripsi' => 'Anda ingin tahu apa filsafat, tetapi selalu tidak sempat, terlalu kabur, abstrak, susah dan bertele tele? Bacalah buku manis ini dimana sophie anak putri 14 tahun, menjadi terpesona karenanya.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e402a8ad79.jpg',
                'id_buku' => 'nov02',
                'kategori' => 'novel',
                'judul' => 'Perahu Kertas',
                'pengarang' => 'Dewi Lestari',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => '2003-11-10',
                'jumlah_halaman' => 444,
                'buku_deskripsi' => 'Perahu Kertas bercerita tentang dua orang yang sama-sama unik bernama Kugy dan Keenan.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e4417e323e.jpeg',
                'id_buku' => 'nov03',
                'kategori' => 'novel',
                'judul' => 'Pulang',
                'pengarang' => 'Tere Liye',
                'penerbit' => 'Sabak grip Nusantara',
                'tahun_terbit' => '2015-11-10',
                'jumlah_halaman' => 838,
                'buku_deskripsi' => '"Pulang" ini adalah novel yang menceritakan perjalanan hidup seorang anak laki-laki bernama Bujang, yang sejak berumur lima belas tahun di sebuah hutan rimba pedalaman Sumatera, rasa takutnya telah direnggut oleh seekor monster mengerikan (induk babi hutan).',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e456c2e275.jpg',
                'id_buku' => 'nov04',
                'kategori' => 'novel',
                'judul' => 'Surat Kecil Untuk Tuhan',
                'pengarang' => 'Agnes Danovar',
                'penerbit' => 'Inandra Publised',
                'tahun_terbit' => '2008-11-10',
                'jumlah_halaman' => 200,
                'buku_deskripsi' => 'Surat kecil untuk Tuhan adalah sebuah buku yang diangkat dari kisah nyata perjuangan gadis remaja bernama Gita Sesa Wanda Cantika alias Keke melawan kanker ganas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e46a08484e.jpg',
                'id_buku' => 'nov05',
                'kategori' => 'novel',
                'judul' => 'Ancika : dia yang bersamaku tahun 1995',
                'pengarang' => 'Pidi baiq',
                'penerbit' => 'Pastel books',
                'tahun_terbit' => '2021-09-02',
                'jumlah_halaman' => 180,
                'buku_deskripsi' => 'menceritakan tentang persahabatan antara Dilan dan Ancika Mehrunisa Rabu. Hubungan mereka yang semakin dekat membuat benih-benih cinta tumbuh dan hubungan mereka pun naik tingkat menjadi hubungan sepasang kekasih.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e63b7841f5.jpg',
                'id_buku' => 'sai01',
                'kategori' => 'sains',
                'judul' => 'Cosmos',
                'pengarang' => 'Karl sagan',
                'penerbit' => '-',
                'tahun_terbit' => '2016-12-18',
                'jumlah_halaman' => 488,
                'buku_deskripsi' => 'Buku "KOSMOS" adalah salah satu buku sains yang paling laris sepanjang sejarah. Dengan prosa jernih yang memukau, ahli astronomi Carl Sagan mengungkapkan alam semesta yang dihuni oleh suatu bentuk kehidupan yang baru saja mulai berpetualang menjelajahi luasnya antariksa.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cover' => '654e64ee16c9a.jpg',
                'id_buku' => 'sai02',
                'kategori' => 'sains',
                'judul' => 'Kanker : Biografi suatu penyakit',
                'pengarang' => 'Siddhartha mukherjee',
                'penerbit' => '-',
                'tahun_terbit' => '2020-04-16',
                'jumlah_halaman' => 682,
                'buku_deskripsi' => 'kanker bukan hanya satu penyakit, melainkan banyak penyakit dengan ciri sama: pertumbuhan sel tak terkendali. Melawan kanker seolah melawan tubuh yang berkhianat: sel-sel kita sendiri yang berubah jadi ganas dan lepas kendali.',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}