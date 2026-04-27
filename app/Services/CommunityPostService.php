<?php

namespace App\Services;

use App\Models\CommunityPost;

class CommunityPostService
{
    public function store(array $data, $communityId)
    {
        try {
            $communityPost = CommunityPost::create([
                'community_id' => $communityId,
                'author_id' => auth()->user()->guardian->id,
                'content' => $data['content'],
                'attachment_url' => $data['attachment_url'] ?? null,
                'attachment_type' => $data['attachment_type'] ?? null
            ]);
            if (!$communityPost) {
                throw new \Exception('Erro ao criar postagem');
            }
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Erro ao criar postagem: ' . $e->getMessage());
        }
    }
}
