<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $table = 'evaluations';

    protected $guarded = [];

    protected $casts = [
        'evaluation_date' => 'date',
        'submitted_at' => 'datetime',
        'part1_submitted_at' => 'datetime',
        'part2_submitted_at' => 'datetime',
        'feedback_monitoring_date' => 'date',
    ];

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function ojtInformation(): BelongsTo
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }
}
