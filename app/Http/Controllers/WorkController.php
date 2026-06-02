<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\WorkRequest;
use App\Http\Resources\WorkResource;
use App\Models\Work;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class WorkController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Work::query()
            ->with('institution')
            ->where('works.is_hidden', false);
        if ($request->has('query')) {
            $query->where('works.title', 'like', "%{$request->input('query')}%")
                ->orWhere('works.description', 'like', "%{$request->input('query')}%");
        }
        $works = $query->paginate(20);

        return WorkResource::collection($works)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(WorkRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['image_path'] = 'uploads/placeholder.png';
        $newWork = Work::query()
            ->create($validated);

        return new WorkResource($newWork)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Work $work): JsonResponse
    {
        if ($work->is_hidden) {
            return response()->json([
                'Not Found',
            ], 404);
        }
        $work->load('institution');

        return new WorkResource($work)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(WorkRequest $request, Work $work): JsonResponse
    {
        $validated = $request->validated();
        $validated['image_path'] = 'uploads/placeholder.png';
        $work->updateOrFail($validated);

        return new WorkResource($work)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * @throws Throwable
     */
    public function hide(Work $work): JsonResponse
    {
        $work->updateOrFail([
            'is_hidden' => true,
        ]);

        return response()->json([
            'message' => 'Obra Ocultada com Sucesso',
        ]);
    }

    /**
     * @throws Throwable
     */
    public function uploadImage(Work $work, Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', Rule::imageFile()->max(5120)],
        ]);
        $imagePath = $this->imageUploadService->upload($request->file('image'));
        if ($imagePath === null) {
            return response()->json([
                'erro' => 'Erro ao fazer upload da imagem',
            ], 500);
        }
        $work->updateOrFail([
            'image_path' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Upload de Imagem Feito com Sucesso',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Work $work): JsonResponse
    {
        if (! $work->is_hidden) {
            return response()->json([
                'erro' => 'Voce nao pode apagar uma obra nao oculta',
            ], 400);
        }
        $work->deleteOrFail();

        return response()->json([
            'message' => 'Obra deletada com sucesso',
        ]);
    }

    public function isbnVerify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'isbns' => ['required', 'array'],
        ]);
        $existingValid = Work::query()
            ->whereIn('works.isbn', $validated['isbns'])
            ->where('works.is_hidden', false)
            ->pluck('isbn')
            ->toArray();
        $validLookup = array_flip($existingValid);
        $results = [];
        $allValid = false;

        foreach ($validated['isbns'] as $isbn) {
            $isValid = isset($validLookup[$isbn]);

            if (! $isValid) {
                $allValid = false;
            } else {
                $allValid = true;
            }
            $results[] = [
                'isbn' => $isbn,
                'status' => $isValid ? 'Válido' : 'Inválido',
            ];
        }

        return response()->json([
            'todosValidos' => $allValid,
            'resultados' => $results,
        ]);
    }
}
