<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SopDocument extends Model
{
    protected $fillable = ['kode_sop', 'judul', 'deskripsi', 'kategori_halaman', 'file_path'];
}
