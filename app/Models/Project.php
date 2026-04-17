<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'NoProyek';
    public $timestamps = true;

    protected $fillable = ['NamaProyek', 'Deskripsi'];

    // Relasi N:M balik ke Skills
    public function skills() {
        return $this->belongsToMany(Skill::class, 'skill_project_bridge', 'NoProyek', 'NoSkill', 'NoProyek', 'NoSkill');
    }
}
