<?php

namespace App\Services;

use App\Models\Guardian;
use App\Models\MessagePrivate;
use Illuminate\Support\Facades\DB;

class MessagePrivateService
{

    /**
     * @throws \Exception
     */
    public function getConversationWith(Guardian $user, int $page = 1, int $per_page = 20)
    {
        $data = [
            'user_id' => $user->id,
            'page' => $page,
            'per_page' => $per_page
        ];

        return DB::select('SELECT * FROM message_privates WHERE (sender_id = ? OR receiver_id = ?) AND (sender_id = ? OR receiver_id = ?) LIMIT ?',
            [
                auth()->user()->guardian->id,
                auth()->user()->guardian->id,
                $data['user_id'],
                $data['user_id'],
                $data['per_page']
            ]);

    }

    /**
     * @throws \Exception
     */
    public function store(array $data)
    {
        try {
            MessagePrivate::create([
                'sender_id' => auth()->user()->id,
                'receiver_id' => $data['receiver_id'],
                'content' => $data['content'],
                'attachment_url' => $data['attachment_url'] ?? null,
                'attachment_type' => $data['attachment_type'] ?? null
            ]);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao enviar mensagem: '.$exception->getMessage());
        }
    }
}
            