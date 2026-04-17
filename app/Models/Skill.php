<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $table = 'skills';
    protected $primaryKey = 'NoSkill';
    public $timestamps = true;

    protected $fillable = ['NamaSkill', 'Kategori', 'LevelTarget'];

    // Relasi 1:1 ke Metadata
    public function metadata() {
        return $this->hasOne(SkillMetadata::class, 'NoSkill', 'NoSkill');
    }

    // Relasi 1:N ke Kursus
    public function courses() {
        return $this->hasMany(CourseResource::class, 'NoSkill', 'NoSkill');
    }

    // Relasi 1:N ke Sertifikat
    public function certifications() {
        return $this->hasMany(Certification::class, 'NoSkill', 'NoSkill');
    }

    // Relasi N:M ke Project (Melalui Bridge)
    public function projects() {
        return $this->belongsToMany(Project::class, 'skill_project_bridge', 'NoSkill', 'NoProyek', 'NoSkill', 'NoProyek');
    }

    // Relasi Dependensi (Skill yang dibutuhkan)
    public function prerequisites() {
        return $this->hasMany(SkillDependency::class, 'NoRequiredSkill', 'NoSkill');
    }

    public function requiredSkills() {
        return $this->hasMany(SkillDependency::class, 'NoPrerequisite', 'NoSkill');
    }
}
