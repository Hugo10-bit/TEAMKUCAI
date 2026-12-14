<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameRule extends Model
{
    protected $fillable = [
        'game_name',
        'game_badge',
        'game_icon',
        'label_en',
        'label_id',
        'outcome_en',
        'outcome_id',
        'outcome_type',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
