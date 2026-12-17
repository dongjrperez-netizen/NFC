<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $fillable = [
        'name', 'title', 'description', 'phone', 'email',
        'location', 'portfolio_url', 'photo_path',
        'showcase_label', 'showcase_url', 'showcase_enabled',
    ];

    protected $casts = ['showcase_enabled' => 'boolean'];

    /** The single card profile (created empty if missing). */
    public static function current(): self
    {
        return static::query()->first() ?? static::create(['name' => 'Your Name']);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? Storage::disk('public')->url($this->photo_path) : null;
    }
}
