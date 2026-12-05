<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Module\StoreModuleRequest;
use App\Http\Requests\Module\UpdateModuleRequest;
use App\Models\Module;
use App\Services\FileUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function __construct(
        private readonly FileUploadService $uploadService
    ) {}

    /**
     * List all modules, optionally filtered by category or search query.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Module::query()
            ->with('user:id,name,email')
            ->withCount('discussions')
            ->orderBy('id');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('search')) {
            $search = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('short_desc', 'like', $search)
                    ->orWhere('category', 'like', $search);
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    /**
     * List modules belonging to a specific category.
     */
    public function byCategory(string $category): JsonResponse
    {
        $modules = Module::query()
            ->with('user:id,name,email')
            ->where('category', urldecode($category))
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $modules,
        ]);
    }

    /**
     * Show a single module with its author and related discussions.
     */
    public function show(Module $module): JsonResponse
    {
        $module->load(['user:id,name,email', 'discussions']);

        return response()->json([
            'success' => true,
            'data' => $module,
        ]);
    }

    /**
     * Store a newly created module with optional image and document uploads.
     */
    public function store(StoreModuleRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;

        $this->handleUploads($request, $validated);

        $module = Module::query()->create($validated);
        $module->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil ditambahkan',
            'id' => $module->id,
            'data' => $module,
        ], 201);
    }

    /**
     * Update an existing module and replace uploaded files if provided.
     */
    public function update(UpdateModuleRequest $request, Module $module): JsonResponse
    {
        $validated = $request->validated();

        $this->handleUploads($request, $validated, $module);

        $module->update($validated);
        $module->load('user:id,name,email');

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil diperbarui',
            'data' => $module,
        ]);
    }

    /**
     * Remove a module and clean up any locally stored files.
     */
    public function destroy(Module $module): JsonResponse
    {
        $this->uploadService->deleteIfLocal($module->image);
        $this->uploadService->deleteIfLocal($module->document);

        $module->delete();

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil dihapus',
        ]);
    }

    /**
     * Handle image and document file uploads for store/update requests.
     *
     * @param  array<string, mixed>  $validated
     */
    private function handleUploads(Request $request, array &$validated, ?Module $existing = null): void
    {
        if ($request->hasFile('image')) {
            if ($existing) {
                $this->uploadService->deleteIfLocal($existing->image);
            }
            $validated['image'] = $this->uploadService->upload($request->file('image'), 'modules');
        } elseif ($existing && array_key_exists('image', $validated) && $validated['image'] !== $existing->image && $validated['image'] !== null) {
            $this->uploadService->deleteIfLocal($existing->image);
        }

        if ($request->hasFile('document')) {
            if ($existing) {
                $this->uploadService->deleteIfLocal($existing->document);
            }
            $validated['document'] = $this->uploadService->upload($request->file('document'), 'documents');
        }
    }
}

