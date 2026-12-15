<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feedback extends Model
{
    protected $fillable = [
        'ticket_reference',
        'page',
        'suggestion_details',
        'screenshot_path',
        'screenshot_original_name',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(FeedbackDetail::class, 'feedback_id');
    }
}
