<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EducationArticle extends Model
{
    protected $fillable = ['kategori', 'judul', 'ringkasan', 'sumber', 'tanggal_publikasi', 'link_sumber', 'gambar_url'];
}
