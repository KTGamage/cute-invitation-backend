<?php

namespace App\Http\Controllers;

use App\Models\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'response' => ['required', 'string', 'in:yes,maybe,no'],
            'message'  => ['nullable', 'string', 'max:1000'],
        ]);

        $response = Response::create([
            'response' => $validated['response'],
            'message'  => $validated['message'] ?? null,
        ]);

        return response()->json([
            'success'      => true,
            'message'      => 'Response saved successfully.',
            'response_id'  => $response->id,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $adminToken = env('ADMIN_TOKEN');
        $providedToken = $request->header('X-Admin-Token');

        if (empty($adminToken) || empty($providedToken) || !hash_equals($adminToken, $providedToken)) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        $responses = Response::latest()->get();

        return response()->json([
            'responses' => $responses,
        ]);
    }
}
