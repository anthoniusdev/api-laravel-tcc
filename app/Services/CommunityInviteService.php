<?php

namespace App\Services;

use App\Models\Community;
use App\Models\CommunityGuardian;
use App\Models\CommunityInvite;
use Illuminate\Support\Facades\DB;

class CommunityInviteService
{
    public function myInvites()
    {
        $guardian = auth()->user()->guardian;
        $invites = CommunityInvite::where('invitee_id', $guardian->id)
            ->where('status', 'pending')
            ->with('community')
            ->get();
        return $invites->map(function ($invite) {
            $community = $invite->community;
            $community = $community->makeHidden(['created_at', 'updated_at', 'id', 'is_active', 'created_by']);
            return [
                'invite_id' => $invite->id,
                'community_detail' => $community
            ];
        });
    }

    public function invite($communityId, $inviteeId)
    {
        DB::transaction(function () use ($communityId, $inviteeId) {
            $community = Community::findOrFail($communityId);
            $inviterId = auth()->user()->guardian->id;

            // Verificar se o usuário já é membro da comunidade
            if ($community->members()->where('guardian_id', $inviteeId)->exists()) {
                throw new \Exception('O usuário já é membro da comunidade.');
            }

            // Verificar se já existe um convite pendente ou não enviado para o mesmo usuário e comunidade
            if (CommunityInvite::where('community_id', $communityId)
                ->where('invitee_id', $inviteeId)
                ->exists()) {
                throw new \Exception('Já existe um convite para este usuário e comunidade.');
            }

            // Criar o convite
            CommunityInvite::create([
                'community_id' => $communityId,
                'inviter_id' => $inviterId,
                'invitee_id' => $inviteeId,
                'status' => 'pending'
            ]);
        });
    }

    public function accept(CommunityInvite $invite)
    {
        return DB::transaction(function () use ($invite) {
            $invite->status = 'accepted';
            $invite->save();

            CommunityGuardian::create([
                'community_id' => $invite->community_id,
                'guardian_id' => $invite->invitee_id,
                'role' => 'member'
            ]);

            return true;
        });
    }

    public function reject(CommunityInvite $invite)
    {
        return DB::transaction(function () use ($invite) {
            $invite->status = 'declined';
            $invite->save();
            return true;
        });
    }
}
