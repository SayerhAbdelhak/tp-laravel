<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{

    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'message' => 'Todos list',
            'data' => $todos
        ], 200);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'priority' => 'in:low,medium,high'
        ]);

        $todo = Todo::create($validated);

        return response()->json([
            'message' => 'Todo created',
            'data' => $todo
        ], 201);
    }


    public function show($id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Todo not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'Todo found',
            'data' => $todo
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Todo not found',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'string',
            'description' => 'nullable|string',
            'priority' => 'in:low,medium,high',
            'completed' => 'boolean'
        ]);

        $todo->update($validated);

        return response()->json([
            'message' => 'Todo updated',
            'data' => $todo
        ], 200);
    }


    public function destroy($id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Todo not found',
                'data' => null
            ], 404);
        }

        $todo->delete();

        return response()->json([
            'message' => 'Todo deleted',
            'data' => null
        ], 204);
    }


    public function complete($id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json([
                'message' => 'Todo not found',
                'data' => null
            ], 404);
        }

        $todo->completed = true;
        $todo->save();

        return response()->json([
            'message' => 'Todo completed',
            'data' => $todo
        ], 200);
    }
}