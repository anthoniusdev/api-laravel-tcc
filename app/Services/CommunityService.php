<?php

namespace App\Services;

use App\Models\Community;
use App\Models\CommunityGuardian;
use App\Models\CommunityInvite;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Guard;

class CommunityService
{
    public function createCommunity(array $attributes, ?UploadedFile $photoProfile = null): Community
    {
        return DB::transaction(function () use ($attributes, $photoProfile) {
            if ($photoProfile) {
                $path = $photoProfile->store('communities', 'public');
                $attributes['photo_profile_path'] = $path;
            }
            $community = Community::create([
                'name' => $attributes['name'],
                'description' => $attributes['description'],
                'created_by' => auth()->user()->id,
                'image_url' => $attributes['photo_profile_path'] ?? null,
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
                } else if ($community->members->count() === 1) {
                    $newAdmin = $community->members->first();
                    CommunityGuardian::where('guardian_id', $newAdmin->id)->update(['role' => 'admin']);
                }
            });
            return true;
        } catch (\Exception $exception) {
            return false;
        }
    }

    public function updateCommunity(Community $community, array $attributes, ?UploadedFile $photoProfile = null): Community|bool
    {
        try {
            if($photoProfile){
                $path = $photoProfile->store('communities', 'public');
                $attributes['photo_profile_path'] = $path;
            }
            DB::transaction(function () use ($community, $attributes) {
                $community->update($attributes);
            });
            return $community;
        } catch (\Exception $exception) {
            return false;
        }
    }

    public function removeMember(Community $community, Guardian $guardian)
    {
        try {
            $communityGuardian = CommunityGuardian::where('community_id', $community->id)->where('guardian_id', $guardian->id)->first();
            if (!$communityGuardian) {
                throw new \Exception('Membro não encontrado na comunidade');
            }
            if ($communityGuardian->guardian_id === $community->created_by) {
                return [
                    'message' => 'Não é possível remover o proprietário da comunidade!',
                    'success' => false,
                    'code' => 403
                ];
            }
            DB::transaction(function () use ($communityGuardian) {
                $communityGuardian->delete();
            });
            return [
                'message' => 'Membro removido com sucesso!',
                'success' => true
            ];
        } catch (\Exception $exception) {
            return [
                'message' => $exception->getMessage(),
                'success' => false
            ];
        }
    }

    public function promoteToAdmin(Community $community, Guardian $guardian)
    {
        $communityGuardian = CommunityGuardian::where('community_id', $community->id)->where('guardian_id', $guardian->id)->first();
        if (!$communityGuardian) {
            throw new \Exception('Membro não encontrado na comunidade', 404);
        }
        if ($communityGuardian->isAdmin()) {
            throw new \Exception('Membro já é um administrador', 403);
        }
        DB::transaction(function () use ($communityGuardian) {
            $communityGuardian->update(['role' => 'admin']);
        });
        return true;
    }

    public function demoteFromAdmin(Community $community, Guardian $guardian)
    {
        $communityGuardian = CommunityGuardian::where('community_id', $community->id)->where('guardian_id', $guardian->id)->first();
        if (!$communityGuardian) {
            throw new \Exception('Membro não encontrado na comunidade', 404);
        }
        if (!$communityGuardian->isAdmin()) {
            throw new \Exception('Membro não é um administrador', 403);
        }
        if ($communityGuardian->guardian_id === $community->created_by) {
            throw new \Exception('Não é possível rebaixar o proprietário da comunidade', 403);
        }
        DB::transaction(function () use ($communityGuardian) {
            $communityGuardian->update(['role' => 'member']);
        });
        return true;
    }

    public function getMyCommunities(array $request)
    {
        $authUser = auth()->user();
        $guardianId = $authUser->guardian->id;
        $page = isset($request['page']) && (int)$request['page'] > 0 ? (int)$request['page'] : 1;
        $limit = isset($request['limit']) ? max(10, min(100, (int)$request['limit'])) : 10;
        $search = isset($request['search']) ? trim($request['search']) : null;

        $query = CommunityGuardian::with(['community.community_posts'])->where('guardian_id', $guardianId);

        if ($search) {
            $query->whereHas('community', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        $mapped = $paginator->getCollection()->map(function ($item) {
            $community = $item->community;
            $lastPost = $community->community_posts->sortByDesc('created_at')->first();
            if ($lastPost) {
                $lastPost->author_name = Guardian::find($lastPost->author_id)->first_name ?? null;
                $lastPost->makeHidden(['community_id', 'created_by', 'updated_at', 'deleted_at', 'author_id', 'id', 'status']);
                $community->last_post = $lastPost;
            } else {
                $community->last_post = null;
            }
            $community->makeHidden(['created_by', 'created_at', 'updated_at', 'deleted_at', 'community_posts']);
            $item->setRelation('community', $community);
            $item->makeHidden(['id', 'guardian_id', 'role', 'created_at', 'updated_at', 'deleted_at', 'community_id']);
            return $item->community;
        });

        $data = $mapped->values()->all();

        return [
            'data' => $data,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }

    public function getCommunityConversation(Community $community, $request)
    {
        $page = isset($request->page) && (int)$request->page > 0 ? (int)$request->page : 1;
        $limit = isset($request->limit) ? max(10, min(100, (int)$request->limit)) : 10;
        if ($request->unread_only) {
            $community_posts = $community->community_posts->orderBy('created_at', 'asc');
            if ($community_posts->isEmpty()) {
                return [
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $limit,
                    'total' => 0,
                ];
            }
            $community_posts_unread = $community->community_posts()
                ->with('status')
                ->whereNot('author_id', auth()->user()->guardian->id)
                ->whereDoesntHave('status', function ($q) {
                    $q->where('guardian_id', auth()->user()->guardian->id)
                        ->where('status', 'read');
                })->get();
            if ($community_posts_unread->isEmpty()) {
                return [
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $limit,
                    'total' => 0,
                ];
            }

            $community_posts_unread->each(function ($post) {
                $post->status()->create([
                    'guardian_id' => auth()->user()->guardian->id,
                    'status' => 'read'
                ]);
            });


            return [
                'data' => $community_posts_unread->map(function ($post) {
                    $post->author_name = Guardian::find($post->author_id)->first_name ?? null;
                    $post->makeHidden(['community_id', 'created_by', 'updated_at', 'deleted_at', 'status']);
                    return $post;
                })->values()->all(),
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => $limit,
                'total' => $community_posts_unread->count(),
            ];
        }
        $query = $community->community_posts()->with('author')->orderBy('created_at', 'asc');

        $paginator = $query->paginate($limit, ['*'], 'page', $page);

        $mapped = $paginator->getCollection()->map(function ($post) {
            $post->author_name = $post->author->first_name ?? Guardian::find($post->author_id)->first_name ?? null;
            $post->makeHidden(['community_id', 'created_by', 'updated_at', 'deleted_at', 'status']);
            return $post;
        });

        return ['data' => $mapped->values()->all(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),];
    }

    public function getCommunityDetails(Community $community)
    {
        $community->owner = User::find($community->created_by)->guardian->load('user');
        $community->members_count = $community->members()->count();
        $community->is_admin = $community->members()->where('guardian_id', auth()->user()->guardian->id)->where('role', 'admin')->exists();
        $community->is_member = $community->members()->where('guardian_id', auth()->user()->guardian->id)->exists();
        $community->makeHidden(['created_at', 'updated_at', 'deleted_at']);
        return $community;
    }

    public function getNotMembersCommunity(Community $community)
    {
        $guardian = auth()->user()->guardian()->with('followers.user')->first();

        if (!$guardian) {
            return collect();
        }

        return $guardian->followers->filter(function ($follower) use ($community) {
            return !$community->members()->where('guardian_id', $follower->id)->exists() or CommunityInvite::where('community_id', $community->id)->where('invitee_id', $follower->id)->exists();
        })->values()->each(function ($follower) {
            $follower->makeHidden(['created_at', 'updated_at', 'deleted_at', 'user_id']);
            $follower->loadMissing('user');
            if ($follower->user) {
                $follower->user->makeHidden(['email', 'phone', 'created_at', 'updated_at', 'deleted_at', 'email_verified_at']);
            }
        });
    }

    public function getTopCommunities()
    {
        return Community::query()
            ->withCount('members')
            ->orderByDesc('members_count')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->each(function (Community $community) {
                $guardianAuth = auth()->user()->guardian;
                $community->is_member = $community->members()->where('guardian_id', $guardianAuth->id)->exists();
                $community->posts_count = $community->community_posts()->count();
                $community->makeHidden(['created_at', 'updated_at', 'deleted_at', 'created_by']);
            });
    }
}
