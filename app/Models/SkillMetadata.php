<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillMetadata extends Model
{
    protected $table = 'skill_metadata';
    protected $primaryKey = 'NoSkill';
    public $incrementing = false; // Karena PK diambil dari Skill (bukan auto-increment)
    public $timestamps = true;

    protected $fillable = ['NoSkill', 'CatatanKhusus'];

    public function skill() {
        return $this->belongsTo(Skill::class, 'NoSkill', 'NoSkill');
    }
}
