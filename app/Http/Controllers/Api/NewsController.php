<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\News\StoreNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Models\News;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private readonly FileUploadService $uploadService
    ) {}

    /**
     * List all news articles, optionally filtered by category or search term.
     */
    public function index(Request $request): JsonResponse
    {
        $query = News::query()
            ->with('user:id,name,email')
            ->orderByDesc('post_date')
            ->orderByDesc('id');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('search')) {
            $search = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('long_desc', 'like', $search)
                    ->orWhere('category', 'like', $search);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    /**
     * Show a single news article with its author.
     */
    public function show(News $news): JsonResponse
    {
        $news->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'data' => $news,
        ]);
    }

    /**
     * Store a newly created news article with optional image and document uploads.
     */
    public function store(StoreNewsRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;

        $this->handleUploads($request, $validated);

        $news = News::query()->create($validated);
        $news->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil ditambahkan',
            'id' => $news->id,
            'data' => $news,
        ], 201);
    }

    /**
     * Update an existing news article and replace uploaded files if provided.
     */
    public function update(UpdateNewsRequest $request, News $news): JsonResponse
    {
        $validated = $request->validated();

        $this->handleUploads($request, $validated, $news);

        $news->update($validated);
        $news->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diperbarui',
            'data' => $news,
        ]);
    }

    /**
     * Delete a news article and clean up any locally stored files.
     */
    public function destroy(News $news): JsonResponse
    {
        $this->uploadService->deleteIfLocal($news->image);
        $this->uploadService->deleteIfLocal($news->document);

        $news->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus',
        ]);
    }

    /**
     * Handle image and document file uploads for store/update requests.
     *
     * @param  array<string, mixed>  $validated
     */
    private function handleUploads(Request $request, array &$validated, ?News $existing = null): void
    {
        if ($request->hasFile('image')) {
            if ($existing) {
                $this->uploadService->deleteIfLocal($existing->image);
            }
            $validated['image'] = $this->uploadService->upload($request->file('image'), 'news');
        }

        if ($request->hasFile('document')) {
            if ($existing) {
                $this->uploadService->deleteIfLocal($existing->document);
            }
            $validated['document'] = $this->uploadService->upload($request->file('document'), 'documents');
        }
    }
}

