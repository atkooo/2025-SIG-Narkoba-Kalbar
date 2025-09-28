<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suspect extends Model
{
    protected $table = 'suspects';
    protected $primaryKey = 'id_tersangka';
    protected $fillable = ['id_kasus','nama','kewarganegaraan','usia'];

    public function case(){ return $this->belongsTo(CaseReport::class,'id_kasus','id_kasus'); }
}
