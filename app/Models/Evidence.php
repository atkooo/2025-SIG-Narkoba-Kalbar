<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    protected $table = 'evidences';
    protected $primaryKey = 'id_barang_bukti';
    protected $fillable = ['id_kasus','nama','jumlah','satuan'];

    public function case(){ return $this->belongsTo(CaseReport::class,'id_kasus','id_kasus'); }
}
