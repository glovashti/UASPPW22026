<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['judul' => 'Laskar Pelangi',            'penulis' => 'Andrea Hirata',       'harga' => 85000,  'tgl_terbit' => '2005-09-05'],
            ['judul' => 'Bumi Manusia',               'penulis' => 'Pramoedya Ananta Toer','harga' => 95000,  'tgl_terbit' => '1980-01-01'],
            ['judul' => 'Negeri 5 Menara',            'penulis' => 'Ahmad Fuadi',          'harga' => 78000,  'tgl_terbit' => '2009-07-01'],
            ['judul' => 'Sang Pemimpi',               'penulis' => 'Andrea Hirata',        'harga' => 75000,  'tgl_terbit' => '2006-01-01'],
            ['judul' => 'Perahu Kertas',              'penulis' => 'Dee Lestari',          'harga' => 82000,  'tgl_terbit' => '2009-08-29'],
            ['judul' => 'Dilan 1990',                 'penulis' => 'Pidi Baiq',            'harga' => 69000,  'tgl_terbit' => '2014-01-01'],
            ['judul' => 'Pulang',                     'penulis' => 'Tere Liye',            'harga' => 88000,  'tgl_terbit' => '2015-01-01'],
            ['judul' => 'Hujan',                      'penulis' => 'Tere Liye',            'harga' => 79000,  'tgl_terbit' => '2016-01-01'],
            ['judul' => 'Rindu',                      'penulis' => 'Tere Liye',            'harga' => 83000,  'tgl_terbit' => '2014-01-01'],
            ['judul' => 'Koala Kumal',                'penulis' => 'Raditya Dika',         'harga' => 65000,  'tgl_terbit' => '2015-01-01'],
            ['judul' => 'Rectoverso',                 'penulis' => 'Dee Lestari',          'harga' => 77000,  'tgl_terbit' => '2008-01-01'],
            ['judul' => 'Supernova',                  'penulis' => 'Dee Lestari',          'harga' => 92000,  'tgl_terbit' => '2001-02-11'],
            ['judul' => 'Ayat-Ayat Cinta',            'penulis' => 'Habiburrahman El Shirazy','harga' => 86000,'tgl_terbit' => '2004-01-01'],
            ['judul' => 'Ketika Cinta Bertasbih',     'penulis' => 'Habiburrahman El Shirazy','harga' => 89000,'tgl_terbit' => '2007-01-01'],
            ['judul' => 'Bidadari-Bidadari Surga',    'penulis' => 'Tere Liye',            'harga' => 80000,  'tgl_terbit' => '2008-01-01'],
            ['judul' => 'Hafalan Shalat Delisa',      'penulis' => 'Tere Liye',            'harga' => 72000,  'tgl_terbit' => '2005-01-01'],
            ['judul' => 'Edensor',                    'penulis' => 'Andrea Hirata',        'harga' => 76000,  'tgl_terbit' => '2007-01-01'],
            ['judul' => 'Maryamah Karpov',            'penulis' => 'Andrea Hirata',        'harga' => 81000,  'tgl_terbit' => '2008-01-01'],
            ['judul' => 'Kambing Jantan',             'penulis' => 'Raditya Dika',         'harga' => 62000,  'tgl_terbit' => '2005-01-01'],
            ['judul' => 'Batas',                      'penulis' => 'Agustinus Wibowo',     'harga' => 94000,  'tgl_terbit' => '2011-01-01'],
            ['judul' => 'Filosofi Kopi',              'penulis' => 'Dee Lestari',          'harga' => 68000,  'tgl_terbit' => '2006-01-01'],
            ['judul' => 'Dua Garis Biru',             'penulis' => 'Lucia Priandarini',    'harga' => 73000,  'tgl_terbit' => '2019-01-01'],
            ['judul' => 'Sirkus Pohon',               'penulis' => 'Andrea Hirata',        'harga' => 87000,  'tgl_terbit' => '2017-01-01'],
            ['judul' => 'Tentang Kamu',               'penulis' => 'Tere Liye',            'harga' => 90000,  'tgl_terbit' => '2016-01-01'],
            ['judul' => 'Praktikum Laravel',          'penulis' => 'Rata Iswada',          'harga' => 120000, 'tgl_terbit' => '2024-01-15'],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
