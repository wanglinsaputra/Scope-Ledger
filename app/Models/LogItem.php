<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'scope',
        'hours',
        'amount',
        'date',
    ];

    protected $casts = [
        'hours' => 'decimal:2',
        'amount' => 'decimal:2',
        'date' => 'date:Y-m-d',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}