<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GenreResource;
use App\Models\Genre;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $genres = Genre::withCount('livres')
            ->orderBy('nom')
            ->get();

        return GenreResource::collection($genres);
    }

    /**
     * Display the specified resource.
     */
    public function show(Genre $genre): GenreResource
    {
        return new GenreResource($genre->loadCount('livres'));
    }
}
