<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'visit_date',
        'client_pic_on_site',
        'notes',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    /**
     * Get the project that this survey belongs to.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the photos for the survey.
     */
    public function photos()
    {
        return $this->hasMany(SurveyPhoto::class);
    }

    /**
     * Get the volume items for the survey.
     */
    public function volumeItems()
    {
        return $this->hasMany(VolumeItem::class);
    }
}
