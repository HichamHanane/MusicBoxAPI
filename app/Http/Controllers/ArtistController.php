<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;

class ArtistController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/artists",
     * tags={"Artists"},
     * summary="List all artists with pagination and optional genre filter",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="genre",
     * in="query",
     * description="Filter artists by musical genre",
     * required=false,
     * @OA\Schema(type="string", example="Rock")
     * ),
     * @OA\Response(
     * response=200,
     * description="Successful operation",
     * @OA\JsonContent(type="object") 
     * ),
     * @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Artist::query();

        if ($genre = $request->query('genre')) {
            $query->where('genre', 'like', "%{$genre}%");
        }

        $artists = $query->paginate(15);

        if ($request->query('with') === 'albums') {
            $artists->load('albums');
        }

        return response()->json($artists);
    }

    /**
     * @OA\Post(
     * path="/api/artists",
     * tags={"Artists"},
     * summary="Create a new artist",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name", "genre", "country"},
     * @OA\Property(property="name", type="string", example="New Artist Name"),
     * @OA\Property(property="genre", type="string", example="Pop"),
     * @OA\Property(property="country", type="string", example="USA")
     * )
     * ),
     * @OA\Response(
     * response=201, 
     * description="Artist created successfully",
     * @OA\JsonContent(type="object")
     * ),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:artists,name',
            'genre' => 'required|string|max:100',
            'country' => 'required|string|max:100',
        ]);

        $artist = Artist::create($validated);

        return response()->json($artist, 201);
    }

    /**
     * @OA\Get(
     * path="/api/artists/{id}",
     * tags={"Artists"},
     * summary="Get details for a specific artist",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer", example=1)
     * ),
     * @OA\Response(response=200, description="Successful operation"),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=404, description="Artist not found")
     * )
     */
    public function show(Artist $artist): JsonResponse
    {
        return response()->json($artist->load('albums'));
    }

    /**
     * @OA\Put(
     * path="/api/artists/{id}",
     * tags={"Artists"},
     * summary="Update a specific artist",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer", example=1)
     * ),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="name", type="string", example="Updated Name"),
     * @OA\Property(property="genre", type="string", example="Electro")
     * )
     * ),
     * @OA\Response(response=200, description="Artist updated successfully"),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(Request $request, Artist $artist): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', Rule::unique('artists')->ignore($artist->id)],
            'genre' => 'sometimes|string|max:100',
            'country' => 'sometimes|string|max:100',
        ]);

        $artist->update($validated);

        return response()->json($artist);
    }

    /**
     * @OA\Delete(
     * path="/api/artists/{id}",
     * tags={"Artists"},
     * summary="Delete a specific artist",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="id",
     * in="path",
     * required=true,
     * @OA\Schema(type="integer", example=1)
     * ),
     * @OA\Response(response=204, description="Artist deleted successfully"),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=404, description="Artist not found")
     * )
     */
    public function destroy(Artist $artist): JsonResponse
    {
        $artist->delete();

        return response()->json(null, 204);
    }
}