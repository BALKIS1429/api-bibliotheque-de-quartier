<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MotCleResource;
use App\Models\MotCle;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MotCleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $motsCles = MotCle::withCount('livres')
            ->orderBy('nom')
            ->get();

        return MotCleResource::collection($motsCles);
    }

    /**
     * Display the specified resource.
     */
    public function show(MotCle $motCle): MotCleResource
    {
        return new MotCleResource($motCle->loadCount('livres'));
    }
}
