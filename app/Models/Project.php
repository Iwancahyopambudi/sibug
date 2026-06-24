<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_code',
        'project_name',
        'description',
        'pm_id',
        'start_date',
        'deadline',
        'completed_date',
        'progress',
        'status',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'start_date'     => 'date',
        'deadline'       => 'date',
        'completed_date' => 'date',
        'is_active'      => 'boolean',
    ];

    /**
     * Project Manager
     */
    public function pm()
    {
        return $this->belongsTo(User::class, 'pm_id');
    }

    /**
     * Semua member project
     */
    public function members()
    {
        return $this->hasMany(ProjectMember::class);
    }

    /**
     * Semua user yang tergabung pada project
     */
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'project_members',
            'project_id',
            'user_id'
        )->withTimestamps();
    }

    /**
     * Semua bug pada project
     */
    public function bugs()
    {
        return $this->hasMany(Bug::class);
    }
}