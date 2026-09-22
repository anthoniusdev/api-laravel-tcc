<?php

namespace App\Services;

use App\Models\MessagePrivate;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MessagePrivateService
{
    /**
     * @throws \Exception
     */
    public function getConversationWith(string $participantId, int $page = 1, int $perPage = 20)
    {
        try {
            $authUserId = auth()->id();
            $participant = $this->profileService()->resolveParticipant($participantId);
            $offset = max(0, ($page - 1) * $perPage);

            $messages = MessagePrivate::query()
                ->where(function ($query) use ($authUserId, $participant) {
                    $query->where('sender_id', $authUserId)
                        ->where('receiver_id', $participant['user']->id);
                })
                ->orWhere(function ($query) use ($authUserId, $participant) {
                    $query->where('sender_id', $participant['user']->id)
                        ->where('receiver_id', $authUserId);
                })
                ->orderBy('created_at')
                ->offset($offset)
                ->limit($perPage)
                ->get();

            $idsToMarkAsRead = $messages
                ->where('receiver_id', $authUserId)
                ->whereIn('status', ['waiting', 'unread'])
                ->pluck('id');

            if ($idsToMarkAsRead->isNotEmpty()) {
                MessagePrivate::query()
                    ->whereIn('id', $idsToMarkAsRead)
                    ->update(['status' => 'read']);
            }

            return $this->formatMessages($messages, $authUserId, markAsRead: true);
        } catch (ModelNotFoundException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao recuperar conversa: ' . $exception->getMessage());
        }
    }

    public function getConversations(int $limit = 100, int $offset = 0, int $page = 1)
    {
        $authUserId = auth()->id();
        $offset = $offset > 0 ? $offset : max(0, ($page - 1) * $limit);

        $conversations = DB::select(
            "
            SELECT *
            FROM (
                SELECT
                    m.content,
                    m.sender_id,
                    m.receiver_id,
                    CASE
                        WHEN m.sender_id < m.receiver_id THEN m.sender_id
                        ELSE m.receiver_id
                    END AS user_a_id,
                    CASE
                        WHEN m.sender_id < m.receiver_id THEN m.receiver_id
                        ELSE m.sender_id
                    END AS user_b_id,
                    m.created_at AS last_updated,
                    ROW_NUMBER() OVER (
                        PARTITION BY
                            CASE
                                WHEN m.sender_id < m.receiver_id THEN m.sender_id
                                ELSE m.receiver_id
                            END,
                            CASE
                                WHEN m.sender_id < m.receiver_id THEN m.receiver_id
                                ELSE m.sender_id
                            END
                        ORDER BY m.created_at DESC, m.id DESC
                    ) AS rn
                FROM message_privates m
                WHERE m.sender_id = ? OR m.receiver_id = ?
            ) ranked
            WHERE rn = 1
            ORDER BY last_updated DESC
            LIMIT ?
            OFFSET ?
            ",
            [$authUserId, $authUserId, $limit, $offset]
        );

        return array_map(function ($conversation) use ($authUserId) {
            $otherUserId = $conversation->user_a_id === $authUserId
                ? $conversation->user_b_id
                : $conversation->user_a_id;

            $otherUser = User::query()
                ->with(['guardian', 'healthProfessional'])
                ->find($otherUserId);

            $unreadCount = MessagePrivate::query()
                ->where('sender_id', $otherUserId)
                ->where('receiver_id', $authUserId)
                ->whereIn('status', ['unread', 'waiting'])
                ->count();

            return [
                'content' => $conversation->content,
                'last_updated' => $conversation->last_updated,
                'sender_by' => $conversation->sender_id === $authUserId ? 'me' : 'other',
                'unread_count' => $unreadCount,
                'other_user' => $otherUser ? $this->profileService()->getProfileSummary($otherUser) : null,
            ];
        }, $conversations);
    }

    /**
     * @throws \Exception
     */
    public function store(array $data, ?UploadedFile $attachment = null)
    {
        try {
            $senderId = auth()->id();
            $participant = $this->profileService()->resolveParticipant($data['receiver_id']);

            if ($participant['user']->id === $senderId) {
                throw new \Exception('Não é possível enviar mensagem para si mesmo.');
            }

            $attachmentUrl = $attachment?->store('message-private', 'public');

            return MessagePrivate::query()->create([
                'sender_id' => $senderId,
                'receiver_id' => $participant['user']->id,
                'content' => $data['content'] ?? null,
                'attachment_url' => $attachmentUrl,
                'attachment_type' => $data['attachment_type'] ?? null,
            ]);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao enviar mensagem: ' . $exception->getMessage());
        }
    }

    public function getNewMessages(int $page = 1, int $perPage = 20)
    {
        try {
            $userId = auth()->id();
            $offset = max(0, ($page - 1) * $perPage);

            $messages = MessagePrivate::query()
                ->where('receiver_id', $userId)
                ->where('status', 'waiting')
                ->orderBy('created_at')
                ->offset($offset)
                ->limit($perPage)
                ->get();

            if ($messages->isNotEmpty()) {
                MessagePrivate::query()
                    ->whereIn('id', $messages->pluck('id'))
                    ->update(['status' => 'unread']);
            }

            return $this->formatMessages($messages, $userId, markAsUnread: true);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao recuperar novas mensagens: ' . $exception->getMessage());
        }
    }

    public function getUnreadMessages()
    {
        try {
            $userId = auth()->id();

            $messages = MessagePrivate::query()
                ->where('receiver_id', $userId)
                ->whereIn('status', ['unread', 'waiting'])
                ->orderBy('created_at')
                ->get();

            $waitingMessages = $messages
                ->where('status', 'waiting')
                ->pluck('id');

            if ($waitingMessages->isNotEmpty()) {
                MessagePrivate::query()
                    ->whereIn('id', $waitingMessages)
                    ->update(['status' => 'unread']);
            }

            return $this->formatMessages($messages, $userId, markAsUnread: true);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao recuperar mensagens não lidas: ' . $exception->getMessage());
        }
    }

    public function markConversationAsRead(string $participantId)
    {
        try {
            $userId = auth()->id();
            $participant = $this->profileService()->resolveParticipant($participantId);

            MessagePrivate::query()
                ->where('sender_id', $participant['user']->id)
                ->where('receiver_id', $userId)
                ->whereIn('status', ['waiting', 'unread'])
                ->update(['status' => 'read']);

            return true;
        } catch (ModelNotFoundException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao marcar conversa como lida: ' . $exception->getMessage());
        }
    }

    public function getLastsConversations()
    {
        try {
            return $this->getConversations(5);
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao recuperar últimas conversas: ' . $exception->getMessage());
        }
    }

    private function formatMessages(
        Collection $messages,
        string $authUserId,
        bool $markAsRead = false,
        bool $markAsUnread = false
    ): Collection {
        return $messages->map(function (MessagePrivate $message) use ($authUserId, $markAsRead, $markAsUnread) {
            if ($message->receiver_id === $authUserId && $markAsRead && in_array($message->status, ['waiting', 'unread'], true)) {
                $message->status = 'read';
            }

            if ($message->receiver_id === $authUserId && $markAsUnread && $message->status === 'waiting') {
                $message->status = 'unread';
            }

            $message->sender_by = $message->sender_id === $authUserId ? 'me' : 'other';

            return $message;
        })->values();
    }

    private function profileService(): UserProfileService
    {
        return new UserProfileService();
    }
}
