<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'start_date',
        'due_date',
        'project_status_id',
    ];

    // =========================
    // RELATIONSHIPS
    // =========================

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function status()
    {
        return $this->belongsTo(ProjectStatus::class, 'project_status_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
