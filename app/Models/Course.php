<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Interest;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\User;


class Course extends Model
{
    protected $fillable = ['title', 'description', 'price', 'teacher_id'];

    protected $hidden = ['created_at', 'updated_at'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function interests()
    {
        return $this->belongsToMany(Interest::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
