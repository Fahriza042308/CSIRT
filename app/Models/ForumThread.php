<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    protected $fillable = ['nama', 'instansi', 'email', 'kategori', 'judul', 'isi', 'is_approved'];
}
