<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContactType;
use App\Http\Requests\InstitutionRequest;
use App\Http\Resources\InstitutionResource;
use App\Models\Institution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Throwable;

final class InstitutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $institutions = Institution::query()
            ->where('institutions.is_active', true)
            ->with(['diretor', 'contatoAdministrativo'])
            ->paginate(20);

        return InstitutionResource::collection($institutions);
    }

    public function inactiveIndex(): AnonymousResourceCollection
    {
        $institutions = Institution::query()
            ->where('institutions.is_active', false)
            ->with(['diretor', 'contatoAdministrativo'])
            ->paginate(20);

        return InstitutionResource::collection($institutions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InstitutionRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $newInstitution = Institution::query()->create($validated);

        $director = $validated['director'];
        $director['type'] = ContactType::DIRECTOR;
        $newInstitution->diretor()->create($director);

        $adminContact = $validated['administrative_contact'];
        $adminContact['type'] = ContactType::ADMINISTRATIVE;
        $newInstitution->contatoAdministrativo()->create($adminContact);

        return new InstitutionResource($newInstitution)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Institution $institution): JsonResponse
    {
        $institution->load(['diretor', 'contatoAdministrativo']);
        if (Auth::user() !== null) {
            $institution->load(['works']);
        } else {
            $institution->load('activeWorks');
        }

        return new InstitutionResource($institution)
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(InstitutionRequest $request, Institution $institution)
    {
        $validated = $request->validated();
        $institution->updateOrFail($validated);

        $director = $validated['director'];
        $director['type'] = ContactType::DIRECTOR;
        $institution->diretor()->updateOrCreate($director);

        $adminContact = $validated['administrative_contact'];
        $adminContact['type'] = ContactType::ADMINISTRATIVE;
        $institution->contatoAdministrativo()->updateOrCreate($adminContact);

        return new InstitutionResource($institution)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * @throws Throwable
     */
    public function disable(Institution $institution): JsonResponse
    {
        $institution->updateOrFail([
            'is_active' => false,
        ]);
        $institution->works()->update([
            'is_hidden' => true,
        ]);

        return response()->json([
            'message' => 'Instituição Desativada com Sucesso!',
        ]);
    }
}
