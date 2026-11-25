<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexLivreRequest;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class LivreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexLivreRequest $request): AnonymousResourceCollection
    {
        $perPage = (int) ($request->validated('per_page') ?? 5);

        $livres = Livre::with('user', 'genre', 'motCles')
            ->when($request->validated('genre'), fn (Builder $query, string $slug) => $query->whereRelation('genre', 'slug', $slug))
            ->when($request->validated('mot_cle'), fn (Builder $query, string $slug) => $query->whereRelation('motCles', 'slug', $slug))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return LivreResource::collection($livres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLivreRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validated['disponible'] = $request->boolean('disponible', true);

        $livre = $request->user()->livres()->create(Arr::except($validated, ['mot_cles']));
        $livre->motCles()->sync($validated['mot_cles'] ?? []);

        return (new LivreResource($livre->load('user', 'genre', 'motCles')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Livre $livre): LivreResource
    {
        return new LivreResource($livre->load('user', 'genre', 'motCles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLivreRequest $request, Livre $livre): LivreResource
    {
        $validated = $request->validated();

        $validated['disponible'] = $request->boolean('disponible', true);

        $livre->update(Arr::except($validated, ['mot_cles']));
        $livre->motCles()->sync($validated['mot_cles'] ?? []);

        return new LivreResource($livre->load('user', 'genre', 'motCles'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livre $livre): Response
    {
        Gate::authorize('delete', $livre);

        $livre->delete();

        return response()->noContent();
    }
}
