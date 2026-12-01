<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuickLinkPage extends Model
{
    protected $fillable = [
        'title',
        'content',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
