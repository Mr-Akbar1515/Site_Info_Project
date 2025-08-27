<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolumeItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'description',
        'length',
        'width',
        'material_name',
    ];

    protected $casts = [
        'length' => 'decimal:2',
        'width' => 'decimal:2',
    ];

    protected $appends = [
        'area'
    ];

    /**
     * Get the survey that this item belongs to.
     */
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    /**
     * Calculate the area for the item.
     */
    public function area(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->length * $this->width,
        );
    }
}
