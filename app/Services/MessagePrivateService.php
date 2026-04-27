<?php

namespace App\Services;

use App\Models\Guardian;
use App\Models\MessagePrivate;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MessagePrivateService
{

    /**
     * @throws \Exception
     */
    public function getConversationWith(Guardian $guardian, int $page = 1, int $per_page = 20)
    {
        $data = [
            'user_id' => $guardian->id,
            'page' => $page,
            'per_page' => $per_page
        ];
//            TODO: adicionar lógica de paginação

        $offset = max(0, ($page - 1) * $per_page);
        $conversation = DB::select(
            'SELECT * FROM message_privates
             WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
             ORDER BY created_at ASC
             LIMIT ? OFFSET ?',
            [
                auth()->user()->id,
                $guardian->user->id,
                $guardian->user->id,
                auth()->user()->id,
                $per_page,
                $offset
            ]
        );
        collect($conversation) ->each(function ($message) {
            if ($message->receiver_id === auth()->user()->id) {
                MessagePrivate::where('id', $message->id)->update(['status' => 'read']);
            }
        });
        return $conversation;
//        TODO: Deve ser feito a atualização do status para 'read' apenas das mensagens que foram recebidas pelo usuário autenticado e que estão com status 'unread' ou 'waiting'
    }

    public function getConversations($limit = 100, $offset = 0, $page = 1)
    {
        $authUserId = auth()->user()->id;

        $conversations = DB::select(
            "
        SELECT *
        FROM (
            SELECT
                m.content,
                m.sender_id,
                m.receiver_id,
                LEAST(m.sender_id, m.receiver_id) AS user_a_id,
                GREATEST(m.sender_id, m.receiver_id) AS user_b_id,
                m.created_at AS last_updated,
                ROW_NUMBER() OVER (
                    PARTITION BY LEAST(m.sender_id, m.receiver_id), GREATEST(m.sender_id, m.receiver_id)
                    ORDER BY m.created_at DESC, m.id DESC
                ) AS rn
            FROM message_privates m
            WHERE m.sender_id = ? OR m.receiver_id = ?
        ) ranked
        WHERE rn = 1
        ORDER BY last_updated DESC
        LIMIT ?
        ",
            [$authUserId, $authUserId, $limit]
        );

        $conversations = array_map(function ($conversation) use ($authUserId) {
            $otherUserId = $conversation->user_a_id == $authUserId
                ? $conversation->user_b_id
                : $conversation->user_a_id;

            $otherGuardian = User::find($otherUserId)?->guardian;

            $unreadCount = MessagePrivate::where('sender_id', $otherUserId)
                ->where('receiver_id', $authUserId)
                ->whereIn('status', ['unread', 'waiting'])
                ->count();

            return [
                'content' => $conversation->content,
                'last_updated' => $conversation->last_updated,
                'sender_by' => $conversation->sender_id == $authUserId ? 'me' : 'other',
                'unread_count' => $unreadCount,
                'other_user' => [
                    'id' => $otherGuardian->id,
                    'first_name' => $otherGuardian->first_name,
                    'last_name' => $otherGuardian->last_name,
                    'photo_profile_path' => $otherGuardian->photo_profile_path,
                ]
            ];
        }, $conversations);

        return $conversations;
    }

    /**
     * @throws \Exception
     */
    public function store(array $data)
    {
        try {
            MessagePrivate::create([
                'sender_id' => auth()->user()->id,
                'receiver_id' => Guardian::find($data['receiver_id'])->user->id,
                'content' => $data['content'],
                'attachment_url' => $data['attachment_url'] ?? null,
                'attachment_type' => $data['attachment_type'] ?? null
            ]);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao enviar mensagem: ' . $exception->getMessage());
        }
    }

    public function getNewMessages(int $page = 1, int $per_page = 20)
    {
        try {
            $userAuth = auth()->user();
//            TODO: adicionar lógica de paginação
            $messages = MessagePrivate::where('receiver_id', $userAuth->id)
                ->where('status', 'waiting')
                ->limit($per_page)
                ->get();
            $messages->each(function ($message) {
                $message->status = 'unread';
                $message->save();
            });
            return $messages;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao recuperar novas mensagens: ' . $exception->getMessage());
        }
    }

    public function getUnreadMessages()
    {
        try {
            $userAuth = auth()->user();
            $messages = MessagePrivate::where('receiver_id', $userAuth->id)
                ->whereIn('status', ['unread', 'waiting'])
                ->get();
            $messages->each(function ($message) {
                if ($message->status === 'waiting') {
                    $message->status = 'unread';
                    $message->save();
                }
            });
            return $messages;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao recuperar mensagens não lidas: ' . $exception->getMessage());
        }
    }

    public function markConversationAsRead(Guardian $guardian)
    {
        try {
            $userAuth = auth()->user();
            MessagePrivate::where(function ($query) use ($userAuth, $guardian) {
                $query->where('sender_id', $guardian->user->id)
                    ->where('receiver_id', $userAuth->id);
            })->whereIn('status', ['unread'])
                ->update(['status' => 'read']);
            return true;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao marcar conversa como lida: ' . $exception->getMessage());
        }
    }

    public function getLastsConversations()
    {
        try {
            $userAuth = auth()->user();
            $conversations = $this->getConversations(5);
            return $conversations;
        }catch (\Exception $exception){
            throw new \Exception('Erro ao recuperar últimas conversas: ' . $exception->getMessage());
        }
    }
}
