<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request): JsonResponse
    {
        $query = Auth::user()->tasks();

        if ($search = $request->get('search')) {
            $query->search($search);
        }
        if ($priority = $request->get('priority')) {
            $query->priority($priority);
        }
        if ($status = $request->get('status')) {
            $query->status($status);
        }

        return response()->json($query->orderBy('created_at', 'desc')->paginate(10));
    }

    public function store(TaskRequest $request): JsonResponse
    {
        $task = Auth::user()->tasks()->create($request->validated());
        return response()->json($task, 201);
    }

    public function show(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return response()->json($task);
    }

    public function update(TaskRequest $request, Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $task->update($request->validated());
        return response()->json($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $task->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }

    public function toggleStatus(Task $task): JsonResponse
    {
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $task->update(['status' => $task->status === 'Pending' ? 'Completed' : 'Pending']);
        return response()->json($task);
    }
}
