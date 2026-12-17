<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    /** Icon names available in the Nuxt app (public/images/icons/{icon}.png). */
    public const ICONS = ['facebook', 'messenger', 'instagram', 'github', 'linkedin', 'web'];

    protected $fillable = ['name', 'icon', 'url', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
