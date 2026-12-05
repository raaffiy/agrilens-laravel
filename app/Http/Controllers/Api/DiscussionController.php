<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Discussion\StoreDiscussionRequest;
use App\Http\Requests\Discussion\UpdateDiscussionRequest;
use App\Models\Discussion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    /**
     * List all forum discussions with optional search or module filter.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Discussion::query()
            ->with(['user:id,name,email', 'module:id,title'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($request->filled('module_id')) {
            $query->where('module_id', $request->integer('module_id'));
        }

        if ($request->filled('search')) {
            $search = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', $search)
                    ->orWhere('answer', 'like', $search);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    /**
     * Show a single discussion thread.
     */
    public function show(Discussion $discussion): JsonResponse
    {
        $discussion->load(['user:id,name,email', 'module:id,title']);

        return response()->json([
            'success' => true,
            'data' => $discussion,
        ]);
    }

    /**
     * Create a new forum question. Associates authenticated user if token is provided.
     */
    public function store(StoreDiscussionRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = auth('sanctum')->id();

        $discussion = Discussion::query()->create($validated);
        $discussion->load(['user:id,name,email', 'module:id,title']);

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil dibuat',
            'id' => $discussion->id,
            'data' => $discussion,
        ], 201);
    }

    /**
     * Update or answer a forum discussion.
     */
    public function update(UpdateDiscussionRequest $request, Discussion $discussion): JsonResponse
    {
        $discussion->update($request->validated());
        $discussion->load(['user:id,name,email', 'module:id,title']);

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil diperbarui',
            'data' => $discussion,
        ]);
    }

    /**
     * Delete a forum discussion.
     */
    public function destroy(Discussion $discussion): JsonResponse
    {
        $discussion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil dihapus',
        ]);
    }
}

