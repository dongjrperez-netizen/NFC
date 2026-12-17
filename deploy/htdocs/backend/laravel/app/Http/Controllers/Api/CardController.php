<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Http\JsonResponse;

class CardController extends Controller
{
    public function show(): JsonResponse
    {
        $profile = Profile::current();

        return response()->json([
            'profile' => [
                'name' => $profile->name,
                'title' => $profile->title,
                'description' => $profile->description,
                'phone' => $profile->phone,
                'email' => $profile->email,
                'location' => $profile->location,
                'portfolio_url' => $profile->portfolio_url,
                'photo_url' => $profile->photoUrl(),
            ],
            'showcase' => $profile->showcase_enabled && $profile->showcase_url ? [
                'label' => $profile->showcase_label ?: 'View My Showcase',
                'url' => $profile->showcase_url,
            ] : null,
            'links' => SocialLink::ordered()->get(['name', 'icon', 'url']),
            'badges' => Badge::ordered()->get()->map(fn (Badge $b) => [
                'image_url' => $b->imageUrl(),
                'url' => $b->url,
            ])->values(),
        ]);
    }
}
