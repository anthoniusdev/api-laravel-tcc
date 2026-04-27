<?php

namespace App\Services;

use App\Models\Community;
use App\Models\Guardian;

class SearchService
{
    public function getResultSearch(string $query)
    {
        $guardianAuthId = auth()->user()->guardian->id;
        $communities = Community::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->get();
        $guardians = Guardian::where('first_name', 'like', "%$query%")
            ->orWhere('last_name', 'like', "%$query%")
            ->get();
        return [
            'community' => [
                'count' => count($communities),
                'data' => $communities->map(function ($community) use ($guardianAuthId) {
                    $community->makeHidden(['created_by', 'created_at', 'updated_at', 'deleted_at']);
                    $community->is_member = $community->members()->where('guardian_id', $guardianAuthId)->exists();
                    $community->posts_count = $community->community_posts()->count();
                    $community->members_count = $community->members()->count();
                    return $community;
                })
            ],
            'guardian' => [
                'count' => count($guardians),
                'data' => $guardians->map(function ($guardian) {
                    $guardian->makeHidden(['email', 'password', 'created_at', 'updated_at', 'deleted_at']);
                    $guardian->is_following
                        = auth()->user()->guardian && auth()->user()->guardian->followed()->where('follower_id', $guardian->id)->exists();
                    $guardian->followers_count = $guardian->followers()->count();
                    $guardian->followed_count = $guardian->followed()->count();
                    $guardian->communities_count = $guardian->communities()->count();
                    $guardian->load('user');
                    if ($guardian->user) {
                        $guardian->user->makeHidden(['email', 'phone', 'created_at', 'updated_at', 'deleted_at', 'email_verified_at']);
                    }
                    return $guardian;
                })

            ]
        ];

    }
}
