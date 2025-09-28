<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseReport extends Model
{
    protected $table = 'cases';
    protected $primaryKey = 'id_kasus';
    protected $fillable = ['nomor_lkn','tanggal_kasus'];

    public function suspects(){ return $this->hasMany(Suspect::class, 'id_kasus', 'id_kasus'); }
    public function evidences(){ return $this->hasMany(Evidence::class,'id_kasus','id_kasus'); }
    public function tkp(){ return $this->hasMany(Tkp::class,'id_kasus','id_kasus'); }
}
