<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tkp extends Model
{
    protected $table = 'tkp';
    protected $primaryKey = 'id_tkp';
    protected $fillable = [
        'id_kasus','province_code','regency_code','district_code','village_code',
        'nama_tkp','detail_tkp','lat','lng','geom'
    ];

    public function case(){ return $this->belongsTo(CaseReport::class,'id_kasus','id_kasus'); }
}
