<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CyberAlert extends Model
{
    protected $fillable = ['tag', 'severity', 'judul', 'ringkasan', 'mitigasi', 'gambar_url'];
}
