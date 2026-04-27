<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetSearchRequest;
use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(GetSearchRequest $request, SearchService $service)
    {
        try {
            $result = $service->getResultSearch($request->validated()['query']);
            return response()->json([
                'message' => 'Busca realizada com sucesso',
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao realizar busca',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
