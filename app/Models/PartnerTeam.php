<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerTeam extends Model
{
    protected $fillable = [
        'name_prefix',
        'name_suffix',
        'chip_text',
        'url',
        'world_api_url',
        'fallback_world',
        'theme',
        'logo_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
