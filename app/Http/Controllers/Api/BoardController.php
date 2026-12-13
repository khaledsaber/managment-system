<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BoardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Board::with('tasks.users')->orderBy('position')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            
        ]);
        $board = $request->user()->createdBoards()->create([...$validated, 
            'position' => (Board::max('position') ?? 0) + 1
        ]);

        return response()->json([
            'message' => 'Board created successfully',
            'board' => $board
        ], 201);
    }

    public function show(Board $board)
    {
        return response()->json($board->load('tasks.users'));
    }

    
    public function update(Request $request, Board $board)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'position' => ['sometimes', 'integer', 'min:0'],
        ]);

        $board->update($validated);
        
        return response()->json([
            'message' => 'Board updated successfully',
            'board' => $board
        ]);
    }

    public function destroy(Board $board)
    {
        $board->delete();
        
        return response()->json([
            'message' => 'Board deleted successfully'
        ]);
    }

    public function destroyMultiple(Request $request):JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array','min:1'],
            'ids.*' => ['integer','exists:boards,id'],
        ]);
        
        $deleted = Board::whereIn('id', $validated['ids'])->delete();
        
        return response()->json([
            'message' => "{$deleted} boards deleted successfully"
        ]);
    }
}
