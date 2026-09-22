<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetConversationsRequest;
use App\Http\Requests\GetConversationWithMessagePrivateRequest;
use App\Http\Requests\GetMessagesMessagePrivateRequest;
use App\Http\Requests\GetUnreadMessagesMessagePrivateRequest;
use App\Http\Requests\StoreMessagePrivate;
use App\Models\MessagePrivate;
use App\Services\MessagePrivateService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class MessagePrivateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMessagePrivate $request, MessagePrivateService $service)
    {
        try {
            $service->store($request->validated(), $request->file('attachment'));

            return response()->json([
                'message' => 'Mensagem enviada com sucesso!'
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao enviar mensagem',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MessagePrivate $messagePrivate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MessagePrivate $messagePrivate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MessagePrivate $messagePrivate)
    {
        //
    }

    /**
     * @throws \Exception
     */
    public function getConversationWith(
        GetConversationWithMessagePrivateRequest $request,
        MessagePrivateService $service,
        string $participantId
    ) {
        try {
            $messages = $service->getConversationWith(
                participantId: $participantId,
                page: $request->validated()['page'] ?? 1,
                perPage: $request->validated()['per_page'] ?? 20
            );

            if ($messages->count() === 0) {
                return response()->json([
                    'message' => 'Nenhuma conversa encontrada com esse usuário',
                    'data' => []
                ], 200);
            }

            return response()->json([
                'message' => 'Conversa recuperada com sucesso!',
                'data' => $messages
            ], 200);
        } catch (ModelNotFoundException $exception) {
            return response()->json([
                'message' => 'Participante nao encontrado',
                'error' => $exception->getMessage()
            ], 404);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao recuperar conversa',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function getNewMessages(GetMessagesMessagePrivateRequest $request, MessagePrivateService $service)
    {
        try {
            $messages = $service->getNewMessages(page: $request->page ?? 1, perPage: $request->per_page ?? 20);

            return response()->json([
                'data' => $messages,
                'message' => $messages->count() > 0 ? 'Novas mensagens recuperadas!' : 'Nenhuma mensagem encontrada!',
                'ok' => true
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'data' => null,
                'message' => 'Erro ao recuperar mensagens',
                'error' => $exception->getMessage()
            ]);
        }
    }

    public function getUnreadMessages(GetUnreadMessagesMessagePrivateRequest $request, MessagePrivateService $service)
    {
        try {
            $messages = $service->getUnreadMessages();

            return response()->json([
                'data' => $messages,
                'message' => $messages->count() > 0 ? 'Mensagens não lidas recuperadas!' : 'Nenhuma mensagem encontrada!',
                'ok' => true
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'data' => null,
                'message' => 'Erro ao recuperar mensagens',
                'error' => $exception->getMessage()
            ]);
        }
    }

    public function getConversations(GetConversationsRequest $request, MessagePrivateService $service)
    {
        try {
            $conversations = $service->getConversations(
                limit: $request->limit ?? 100,
                offset: $request->offset ?? 0,
                page: $request->page ?? 1
            );

            return response()->json([
                'data' => $conversations,
                'message' => count($conversations) > 0 ? count($conversations) . ' conversa(s) recuperada(s)!' : 'Nenhuma conversa encontrada!',
                'ok' => true
            ]);
        } catch (\Exception $exception) {
            return response()->json([
                'data' => null,
                'message' => 'Erro ao recuperar conversas',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function markConversationAsRead(string $participantId, MessagePrivateService $service)
    {
        try {
            if ($service->markConversationAsRead($participantId)) {
                return response()->json([
                    'message' => 'Conversa marcada como lida com sucesso!'
                ], 200);
            }

            throw new \Exception('Erro ao marcar conversa como lida');
        } catch (ModelNotFoundException $exception) {
            return response()->json([
                'message' => 'Participante nao encontrado',
                'error' => $exception->getMessage()
            ], 404);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao marcar conversa como lida',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function getLastsConversations(MessagePrivateService $service)
    {
        try {
            $conversations = $service->getLastsConversations();

            return response()->json([
                'data' => $conversations,
                'message' => count($conversations) > 0 ? count($conversations) . ' conversa(s) recuperada(s)!' : 'Nenhuma conversa encontrada!',
                'ok' => true
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'data' => null,
                'message' => 'Erro ao recuperar últimas conversas',
                'error' => $exception->getMessage()
            ], 500);
        }
    }
}
