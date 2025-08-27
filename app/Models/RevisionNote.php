<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevisionNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'notes',
    ];

    /**
     * Get the project that this note belongs to.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user (director) who wrote the note.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
