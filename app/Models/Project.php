<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'client_id',
        'user_id',
    ];

    /**
     * Get the client that owns the project.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the user (surveyor) that owns the project.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the survey associated with the project.
     */
    public function survey()
    {
        return $this->hasOne(Survey::class);
    }

    /**
     * Get the revision notes for the project.
     */
    public function revisionNotes()
    {
        return $this->hasMany(RevisionNote::class);
    }
}
