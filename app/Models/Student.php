<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];

    public function scores() {
        return $this->hasMany(Score::class);
    }
    
    public function class() {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
}
