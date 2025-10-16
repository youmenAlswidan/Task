<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'creator_id',
        'assignee_id',
        'code',
        'title',
        'description',
        'status', 
        'priority', 
        'window_due'
    ];

    // ===== Relationships =====
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function labels()
    {
        return $this->belongsToMany(Label::class);
    }

    // ===== Accessors & Mutators =====
    public function setCodeAttribute($value)
    {
        $this->attributes['code'] = strtoupper($value);
    }

    public function getTitleAttribute($value)
    {
        return ucwords($value);
    }

    // ===== Scopes =====
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeUrgent($query)
    {
        return $query->where('priority', 'high');
    }

    // ===== Casts =====
    protected $casts = [
        'window_due' => \App\Casts\WindowDueCast::class,
    ];
}
