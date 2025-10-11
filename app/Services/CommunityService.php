<?php

namespace App\Services;

use App\Models\Community;
use App\Models\CommunityGuardian;
use Illuminate\Support\Facades\DB;

class CommunityService
{
    public function createCommunity(array $attributes): Community
    {
        return DB::transaction(function () use ($attributes) {
            $community = Community::create([
                'name' => $attributes['name'],
                'description' => $attributes['description'],
                'created_by' => auth()->user()->id,
                'image_url' => $attributes['image_url'] ?? null,
            ]);
            CommunityGuardian::create([
                'community_id' => $community->id,
                'guardian_id' => auth()->user()->guardian->id,
                'role' => 'admin'
            ]);
            return $community;
        });
    }

    public function joinCommunity(array $attributes): CommunityGuardian
    {
        return DB::transaction(function () use ($attributes) {
            return CommunityGuardian::create([
                'community_id' => $attributes['community_id'],
                'guardian_id' => auth()->user()->guardian->id,
                'role' => 'member'
            ]);
        });
    }

    public function leaveCommunity(Community $community): bool
    {
        try {
            DB::transaction(function () use ($community) {
                CommunityGuardian::where('community_id', $community->id)
                    ->where('guardian_id', auth()->user()->guardian->id)
                    ->delete();
                if ($community->members->isEmpty()) {
                    $community->delete();
                }else if($community->members->count() === 1) {
                    $newAdmin = $community->members->first();
                    CommunityGuardian::where('guardian_id', $newAdmin->id)->update(['role' => 'admin']);
                }
            });
            return true;
        } catch (\Exception $exception) {
            return false;
        }
    }

    public function updateCommunity(Community $community, array $attributes): Community|bool
    {
        try {
            DB::transaction(function () use ($community, $attributes) {
                $community->update($attributes);
            });
            return $community;
        } catch (\Exception $exception) {
            return false;
        }
    }

}
            