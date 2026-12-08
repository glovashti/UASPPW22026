<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database (secara default Laravel akan membaca 'bukus')
    protected $table = 'buku';

    // Menentukan kolom mana saja yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'judul',
        'penulis',
        'harga',
        'tgl_terbit',
        'cover',
    ];

    // Jika atribut tgl_terbit ingin diperlakukan sebagai instance Carbon
    protected $dates = ['tgl_terbit'];
}