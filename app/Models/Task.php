<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Section;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'name',
        'description',
        'assigned_to',
        'start_date',
        'due_date',
        'finished_at',
        'project_status_id',
        'order',
    ];

    public function section()
{
    return $this->belongsTo(Section::class);
}


    public function project() {
        return $this->belongsTo(Project::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function status() {
        return $this->belongsTo(ProjectStatus::class, 'project_status_id');
    }
}
