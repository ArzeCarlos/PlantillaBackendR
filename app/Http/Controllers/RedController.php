<?php

namespace App\Http\Controllers;

use App\Models\Red;
use Illuminate\Http\Request;
use App\Services\RedService;
use Illuminate\Http\JsonResponse;

class RedController extends Controller
{
    protected $redService;

    public function __construct(RedService $redService)
    {
        $this->redService = $redService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $result = $this->redService->findAll();
        return response()->json($result);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // En API REST normalmente no se usa
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $result = $this->redService->create($request->all());
        return response()->json($result);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $result = $this->redService->findOne($id);
        return response()->json($result);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Red $red)
    {
        // En API REST normalmente no se usa
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $result = $this->redService->update($id, $request->all());
        return response()->json($result);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $result = $this->redService->delete($id);
        return response()->json($result);
    }
}
