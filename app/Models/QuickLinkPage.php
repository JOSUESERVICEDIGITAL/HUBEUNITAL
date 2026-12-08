<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuickLinkPage extends Model
{
    protected $fillable = [
        'title',
        'content',
        'is_published',
        'about_data',
        'privacy_data',
        'terms_data',
        'services_data',
        'business_plan_path',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'about_data' => 'array',
            'privacy_data' => 'array',
            'terms_data' => 'array',
            'services_data' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
