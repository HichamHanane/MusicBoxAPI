<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;

class AlbumController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/albums",
     * tags={"Albums"},
     * summary="List all albums with artist details and pagination",
     * security={{"sanctum":{}}}, 
     * @OA\Response(
     * response=200,
     * description="Successful operation",
     * @OA\JsonContent(type="object") 
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(): JsonResponse
    {
        // Eager load the artist for every album for performance
        return response()->json(
            Album::with('artist')->paginate(20)
        );
    }

    /**
     * @OA\Post(
     * path="/api/albums",
     * tags={"Albums"},
     * summary="Create a new album",
     * security={{"sanctum":{}}}, 
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"artist_id", "title", "release_year"},
     * @OA\Property(property="artist_id", type="integer", example=1, description="ID of the associated artist."),
     * @OA\Property(property="title", type="string", example="Greatest Hits"),
     * @OA\Property(property="release_year", type="integer", example=2023)
     * )
     * ),
     * @OA\Response(
     * response=201, 
     * description="Album created successfully",
     * @OA\JsonContent(type="object")
     * ),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'artist_id' => 'required|exists:artists,id',
            'title' => [
                'required',
                'string',
                'max:255',
                // Ensure album title is unique for a given artist
                Rule::unique('albums')->where(fn($query) => $query->where('artist_id', $request->artist_id)),
            ],
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $album = Album::create($validated);

        return response()->json($album->load('artist'), 201);
    }

    /**
     * @OA\Get(
     * path="/api/albums/{id}",
     * tags={"Albums"},
     * summary="Get details for a specific album, including its songs",
     * security={{"sanctum":{}}}, 
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer", example=1)),
     * @OA\Response(response=200, description="Successful operation"),
     * @OA\Response(response=404, description="Album not found")
     * )
     */
    public function show(Album $album): JsonResponse
    {
        // Eager load the artist and all songs for the detail view
        return response()->json(
            $album->load(['artist', 'songs'])
        );
    }

    /**
     * @OA\Put(
     * path="/api/albums/{id}",
     * tags={"Albums"},
     * summary="Update a specific album",
     * security={{"sanctum":{}}}, 
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer", example=1)),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="title", type="string", example="The Remastered Collection"),
     * @OA\Property(property="release_year", type="integer", example=2024)
     * )
     * ),
     * @OA\Response(response=200, description="Album updated successfully"),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(Request $request, Album $album): JsonResponse
    {
        $validated = $request->validate([
            'artist_id' => 'sometimes|exists:artists,id',
            'title' => 'sometimes|string|max:255',
            'release_year' => 'sometimes|integer|min:1900|max:' . date('Y'),
        ]);

        $album->update($validated);

        return response()->json($album->load('artist'));
    }


    /**
     * @OA\Delete(
     * path="/api/albums/{id}",
     * tags={"Albums"},
     * summary="Delete a specific album",
     * security={{"sanctum":{}}}, 
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer", example=1)),
     * @OA\Response(response=204, description="Album deleted successfully"),
     * @OA\Response(response=404, description="Album not found")
     * )
     */
    public function destroy(Album $album): JsonResponse
    {
        $album->delete();
        return response()->json(null, 204);
    }
}