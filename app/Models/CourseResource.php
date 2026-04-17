<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseResource extends Model
{
    protected $table = 'courses_resources';
    protected $primaryKey = 'NoResource';
    public $timestamps = true;

    protected $fillable = ['NoSkill', 'NamaKursus', 'Platform', 'LinkResource', 'Status'];

    public function skill() {
        return $this->belongsTo(Skill::class, 'NoSkill', 'NoSkill');
    }
}
