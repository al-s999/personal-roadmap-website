<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $table = 'certifications';
    protected $primaryKey = 'NoSertifikasi';
    public $timestamps = true;

    protected $fillable = ['NoSkill', 'NamaSertifikat', 'LembagaPenerbit', 'TglKedaluwarsa'];

    public function skill() {
        return $this->belongsTo(Skill::class, 'NoSkill', 'NoSkill');
    }
}
