<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetConversationMessagePrivateRequest;
use App\Http\Requests\GetConversationWithMessagePrivateRequest;
use App\Http\Requests\StoreMessagePrivate;
use App\Models\Guardian;
use App\Models\MessagePrivate;
use App\Services\MessagePrivateService;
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
            $service->store($request->validated());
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
    public function getConversationWith(GetConversationWithMessagePrivateRequest $request, MessagePrivateService $service, Guardian $guardian)
    {
        $messages = $service->getConversationWith(user: $guardian, page: $request->page ?? 1, per_page: $request->per_page ?? 20);
        return response()->json($messages);
    }
}
