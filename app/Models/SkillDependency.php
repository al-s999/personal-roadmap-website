<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillDependency extends Model
{
    protected $table = 'skill_dependency';
    protected $primaryKey = 'NoDependensi';
    public $timestamps = true;

    protected $fillable = [
        'NoPrerequisite',
        'NoRequiredSkill'
    ];

    // Relationships
    public function prerequisiteSkill()
    {
        return $this->belongsTo(Skill::class, 'NoPrerequisite', 'NoSkill');
    }

    public function requiredSkill()
    {
        return $this->belongsTo(Skill::class, 'NoRequiredSkill', 'NoSkill');
    }
}
