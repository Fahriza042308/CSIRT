<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    protected $fillable = [
        'ticket_code', 'instansi', 'tlp', 'kritikalitas',
        'jenis_insiden', 'kronologi', 'status', 'catatan_soc'
    ];
}
