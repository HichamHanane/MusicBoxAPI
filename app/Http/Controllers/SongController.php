<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SongController extends Controller
{
    /**
     * @OA\Get(
     * path="/api/songs",
     * tags={"Songs"},
     * summary="List all songs, supporting search by title or artist name",
     * security={{"sanctum":{}}},
     * @OA\Parameter(
     * name="search",
     * in="query",
     * required=false,
     * description="Search by song title or artist name",
     * @OA\Schema(type="string")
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
        $query = Song::with(['album.artist']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                // Search by Song Title
                $q->where('title', 'like', "%{$search}%")
                    // Search by Artist Name (using whereHas on nested relation)
                    ->orWhereHas('album.artist', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return response()->json(
            $query->paginate(20)
        );
    }

    /**
     * @OA\Post(
     * path="/api/songs",
     * tags={"Songs"},
     * summary="Create a new song",
     * security={{"sanctum":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"album_id", "title", "duration_seconds"},
     * @OA\Property(property="album_id", type="integer", example=1, description="ID of the associated album."),
     * @OA\Property(property="title", type="string", example="New Track Title"),
     * @OA\Property(property="duration_seconds", type="integer", example=240, description="Duration in seconds.")
     * )
     * ),
     * @OA\Response(
     * response=201, 
     * description="Song created successfully",
     * @OA\JsonContent(type="object")
     * ),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'album_id' => 'required|exists:albums,id',
            'title' => 'required|string|max:255',
            'duration_seconds' => 'required|integer|min:10',
        ]);

        $song = Song::create($validated);

        return response()->json($song->load('album.artist'), 201);
    }

    /**
     * @OA\Get(
     * path="/api/songs/{id}",
     * tags={"Songs"},
     * summary="Get details for a specific song",
     * security={{"sanctum":{}}},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer", example=1)),
     * @OA\Response(response=200, description="Successful operation"),
     * @OA\Response(response=404, description="Song not found")
     * )
     */
    public function show(Song $song): JsonResponse
    {
        return response()->json($song->load('album.artist'));
    }

    /**
     * @OA\Put(
     * path="/api/songs/{id}",
     * tags={"Songs"},
     * summary="Update a specific song",
     * security={{"sanctum":{}}},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer", example=1)),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="title", type="string", example="Updated Track Title"),
     * @OA\Property(property="duration_seconds", type="integer", example=250)
     * )
     * ),
     * @OA\Response(response=200, description="Song updated successfully"),
     * @OA\Response(response=401, description="Unauthenticated"),
     * @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(Request $request, Song $song): JsonResponse
    {
        $validated = $request->validate([
            'album_id' => 'sometimes|exists:albums,id',
            'title' => 'sometimes|string|max:255',
            'duration_seconds' => 'sometimes|integer|min:10',
        ]);

        $song->update($validated);

        return response()->json($song->load('album.artist'));
    }

    /**
     * @OA\Delete(
     * path="/api/songs/{id}",
     * tags={"Songs"},
     * summary="Delete a specific song",
     * security={{"sanctum":{}}},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer", example=1)),
     * @OA\Response(response=204, description="Song deleted successfully"),
     * @OA\Response(response=404, description="Song not found")
     * )
     */
    public function destroy(Song $song): JsonResponse
    {
        $song->delete();
        return response()->json(null, 204);
    }
}