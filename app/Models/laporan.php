<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class laporan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'laporan';

    protected $fillable = [
        'Tanggal',
        'Foto',
        'departemen_supervisor_id', 
        'area_id',                  
        'penanggung_jawab_id',      
        'kategori_masalah',
        'deskripsi_masalah',
        'tenggat_waktu',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'Foto' => 'array',
    ];

    /**
     * Get array of valid photos (existing files)
     *
     * @return array
     */
    public function getValidPhotosAttribute()
    {
        if (!empty($this->Foto) && is_array($this->Foto)) {
            return collect($this->Foto)->filter(function($foto) {
                return file_exists(public_path('images/' . $foto));
            })->toArray();
        }
        
        return [];
    }

    public function penyelesaian()
    {
        return $this->hasOne(\App\Models\Penyelesaian::class, 'laporan_id');
    }

    public function departemenSupervisor()
    {
        return $this->belongsTo(DepartemenSupervisor::class, 'departemen_supervisor_id', 'id');
    }
    
    public function area()
    {
        return $this->belongsTo(Area::class);
    }
    
    public function penanggungJawab()
    {
        return $this->belongsTo(PenanggungJawab::class);
    }
}