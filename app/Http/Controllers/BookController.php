<?php

namespace App\Http\Controllers;

use App\Repositories\BookRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BookController extends Controller
{
    private BookRepository $repo;

    public function __construct()
    {
        $this->repo = new BookRepository();
    }

    public function index(): JsonResponse
    {
        return response()->json($this->repo->getAll());
    }

    public function show(int $id): JsonResponse
    {
        $book = $this->repo->find($id);
        if (!$book) {
            return response()->json(['error' => 'Nem található'], 404);
        }
        return response()->json($book);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'isbn'         => 'nullable|string|max:20',
            'price'        => 'nullable|numeric',
            'description'  => 'nullable|string',
            'cover_url'    => 'nullable|string|max:500',
            'ratings'      => 'nullable|numeric|min:0|max:5',
            'author_id'    => 'required|integer|exists:authors,id',
            'publisher_id' => 'required|integer|exists:publishers,id',
            'category_id'  => 'required|integer|exists:categories,id',
        ]);

        $newId = $this->repo->create($data);
        return response()->json(['id' => $newId], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['error' => 'Nem található'], 404);
        }

        $data = $request->validate([
            'name'         => 'sometimes|string|max:255',
            'isbn'         => 'sometimes|nullable|string|max:20',
            'price'        => 'sometimes|nullable|numeric',
            'description'  => 'sometimes|nullable|string',
            'cover_url'    => 'sometimes|nullable|string|max:500',
            'ratings'      => 'sometimes|nullable|numeric|min:0|max:5',
            'author_id'    => 'sometimes|integer|exists:authors,id',
            'publisher_id' => 'sometimes|integer|exists:publishers,id',
            'category_id'  => 'sometimes|integer|exists:categories,id',
        ]);

        $updated = $this->repo->update($id, $data);
        return response()->json($updated, 202);
    }

    public function destroy(int $id): JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['error' => 'Nem található'], 404);
        }

        $this->repo->delete($id);
        return response()->json(null, 204);
    }
}
